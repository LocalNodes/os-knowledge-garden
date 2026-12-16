---
phase: 19-siwe-hardening-waap-login-threat-model
plan: 09
subsystem: auth
tags: [siwe, waap, import-map, sri, walletconnect, drupal-block, big-pipe, d-07, d-09, d-10, d-19, d-20, waap-01]
status: complete

requires:
  - phase: 19-08
    provides: "siwe_login 1.0.x pushed to drupal.org at 9a53d51 (waap-connector branches from it)"
  - phase: 19-02
    provides: "19-WAAP-SPIKE.md (WaaP 2.4.2 /evm graph, six sha384 hashes, Graph verdict: evm) and 19-APPKIT-SPIKE.md (option-2 WalletConnect stub, sign through window.waap)"
provides:
  - "siwe_login_waap submodule on the LOCAL, unpushed clone branch waap-connector (4 commits on 9a53d51; differs from 1.0.x only under modules/siwe_login_waap/)"
  - "One 'Sign in' button: WaaP modal with email, Google, Browser Wallet and WalletConnect (stubbed: shows 'not available'); signs the standard SIWE message and posts {message, signature} to /siwe/verify"
  - "SRI import map: six pinned jsDelivr modules plus the module-local WalletConnect stub, whose integrity key is built from the request's scheme, host and base path"
  - "fresh3 settings.php: WAAP_ENVIRONMENT / WALLETCONNECT_PROJECT_ID -> siwe_login_waap.settings"
  - "DDEV dev site ready for 19-10: siwe_login_waap enabled, SIWE block in the socialblue header, project ID present in the web container"
affects: [19-10, 19-11, 19-12]

actuals:
  tokens: 30000
  tasks: 2
  commits: 8
  plan_commits_fresh3: 1
  clone_commits: 4
plan_head_before: 0271dc20d9554d5e88b5f46474888f35aab23a40
plan_head_after: f36a244
clone_head_before: 9a53d51
clone_head_after: 8b450b1

tech-stack:
  added: ["@human.tech/waap-sdk 2.4.2 (runtime, jsDelivr, SRI; not committed)"]
  patterns:
    - "Import map attached as html_head in hook_block_view_BASE_BLOCK_ID_alter; build-stage alter only sets #create_placeholder FALSE plus cacheability (settings dependency, url.site)"
    - "Appended TrustedCallbackInterface #pre_render to change block content after BlockViewBuilder::preRender builds it"
    - "Module-local import-map entries: config stores a module-relative path; the absolute URL (and integrity key) is built per request; the block varies by url.site"
    - "ES-module library with preprocess: false so JS aggregation can't concatenate it with classic scripts"

key-files:
  created:
    - repos/siwe_login/modules/siwe_login_waap/siwe_login_waap.info.yml
    - repos/siwe_login/modules/siwe_login_waap/siwe_login_waap.module
    - repos/siwe_login/modules/siwe_login_waap/siwe_login_waap.libraries.yml
    - repos/siwe_login/modules/siwe_login_waap/src/ImportMapBuilder.php
    - repos/siwe_login/modules/siwe_login_waap/src/SiweLoginBlockPreRender.php
    - repos/siwe_login/modules/siwe_login_waap/config/install/siwe_login_waap.settings.yml
    - repos/siwe_login/modules/siwe_login_waap/config/schema/siwe_login_waap.schema.yml
    - repos/siwe_login/modules/siwe_login_waap/js/siwe-login-waap.js
    - repos/siwe_login/modules/siwe_login_waap/js/walletconnect-unavailable.js
    - repos/siwe_login/modules/siwe_login_waap/tests/src/Unit/ImportMapTest.php
    - repos/siwe_login/modules/siwe_login_waap/tests/src/Functional/ConnectorAttachmentTest.php
    - .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/browser-verify/waap-connector-{1-login,2-modal,3-walletconnect-stub,4-browser-wallet-logged-in}.png
  modified:
    - html/sites/default/settings.php

key-decisions:
  - "Option 2 per Tom (he said to go with option 1, bundling AppKit, and that option 2 is acceptable if that does not work; option 1 ruled out by Reown's proprietary licence): authentication_methods default [email, social, wallet], show_siwe_wallet_button default FALSE, the three @reown/* specifiers map to one sha384-pinned module-local stub"
  - "Local stub lives in config as local_modules [{path, hash, specifiers}] (not inside sdk_integrity), so the shipped invariant 'every sdk_imports url has a hash' stays literal and the absolute URL is built per request"
  - "ImportMapBuilder refuses non-http(s)/relative URLs, non-sha384 hashes and unsafe local paths; the view alter fails closed (no import map, logged) on a bad config"
  - "The mount element keeps siwe_login/siwe_login_styles (placement CSS only, no wallet code) so Sign in sits where the legacy button sat in the Open Social header"
  - "Connector signs through window.waap after an 'injected' or 'walletconnect' login, else through the initWaaP() object; personal_sign gets the hex-encoded UTF-8 message"

# WAAP-01 is not closed here: the email/social login itself is 19-10's UAT.
requirements-completed: []

duration: 24min
completed: 2026-11-04
---

# Phase 19 Plan 09: WaaP connector (siwe_login_waap) Summary

**The DDEV login page now shows one "Sign in" button. It opens the WaaP window with email, Google, Browser Wallet and WalletConnect. Browser Wallet signed in a test wallet through the normal /siwe/nonce → /siwe/verify path. WalletConnect shows "not available on this site" as a Drupal error. The WaaP SDK loads through an SRI import map, and Chrome logged no integrity or console errors. All of it is on the local, unpushed clone branch `waap-connector`.**

## Performance

- **Duration:** 24 min
- **Started:** 2026-11-04T20:41:32Z
- **Completed:** 2026-11-04T21:05:00Z
- **Tasks:** 2 of 2
- **Files:** 11 created in the clone, 1 modified in fresh3, 4 evidence screenshots

## Accomplishments

- **Submodule `siwe_login_waap`** (clone, branch `waap-connector` from 9a53d51). It holds settings, schema, `ImportMapBuilder`, the view/build alters, `SiweLoginBlockPreRender`, the connector ES module and the WalletConnect stub. It has no route, controller or login service (D-07). `git diff --name-only 1.0.x waap-connector` lists only `modules/siwe_login_waap/` files.
- **Import map:** the six WaaP 2.4.2 `/evm` modules come from jsDelivr, each with sha384 (recomputed live today, all six match 19-WAAP-SPIKE.md). The three `@reown/*` specifiers map to `js/walletconnect-unavailable.js`, whose sha384 (`sha384-G4iN…3/X`) is recomputed from the module copy and matches the spike's. On DDEV the stub's import URL and integrity key are both `https://fresh3.ddev.site/modules/contrib/siwe_login/modules/siwe_login_waap/js/walletconnect-unavailable.js`. The file is served as `text/javascript`.
- **One button (D-10):** with `show_siwe_wallet_button` FALSE (the new default), the legacy button, `siwe-login.js`, `siwe-browser-wrapper.js` and the ethers UMD file never reach the page. With TRUE, the legacy button stays, relabelled "Use a browser wallet", after the Sign in mount.
- **fresh3 settings.php:** `WAAP_ENVIRONMENT` and `WALLETCONNECT_PROJECT_ID` map to `siwe_login_waap.settings`, each only when set. The project ID value is in no tracked file. the project-ID prefix `git grep` is empty in both repos before every commit.

## Task Commits

Clone (`repos/siwe_login`, branch `waap-connector`, not pushed):

1. **Task 1 RED:** `0d23a24` test(waap): failing ImportMapTest for the SRI import map (D-09)
2. **Task 1 GREEN:** `b461f98` feat(waap): connector scaffold with SRI import map (D-07, D-09)
3. **Task 2:** `f0318fe` feat(waap): single Sign in button via WaaP EIP-1193 signer; attachment render test (D-10, WAAP-01)
4. **Task 2 fix from the browser check:** `8b450b1` fix(waap): Sign in sits where the wallet button sat; refusals log as warnings

fresh3 (`main`):

5. **Task 2:** `09921f1` feat(19): per-instance WaaP environment / WalletConnect project ID overrides (D-20)

Measured fresh3 `rev-list` from the ledger base 0271dc2 is 8 (at f36a244). Seven of those are concurrent Phase 20/22 commits, and 09921f1 is this plan's only fresh3 code commit. The SUMMARY docs commit is extra.

## Tests

- **ImportMapTest** (unit): 18 tests, 58 assertions, green.
- **ConnectorAttachmentTest** (functional, with page_cache, dynamic_page_cache and big_pipe): 6 tests, 150 assertions, green. The cases are cold, warm (page cache HIT), anonymous session (no HIT), wallet button off, config change without a cache clear, and the wallet-method rules. The cold case also checks the decoded import map equals the expected map, the stub key is `$baseUrl/<module path>/js/walletconnect-unavailable.js`, the stub's hash equals the file's sha384, the stub is served, and `X-Drupal-Cache-Contexts` contains `url.site`.
- **Mutation checks:** I dropped the appended `#pre_render`, and testColdRender plus testWalletButtonOffDropsLegacyAssets failed (0 mount elements). I dropped only `url.site`, and testColdRender failed on the cache-contexts header. Both mutations were reverted.
- **Full suite on waap-connector (at 8b450b1):** `repos/siwe_login/tests` gave 231 tests, 1263 assertions, 1 skipped, exit 0 in 6:37. That equals the 9a53d51 baseline of 231 and 1 skip, so the submodule changes nothing in siwe_login. `modules/siwe_login_waap/tests` gave 24 tests, 208 assertions, exit 0 (18 ImportMapTest and 6 ConnectorAttachmentTest). Run: `ddev exec 'cd /var/www/html && SIMPLETEST_DB=mysql://db:db@db:3306/db SIMPLETEST_BASE_URL=http://web vendor/bin/phpunit -c /var/www/html/html/core/phpunit.xml <path>'`.

### TDD Gate Compliance

`tdd_mode` is off, so the classifier was not run. This follows 19-04/06/13. RED `0d23a24` came before GREEN `b461f98`. Semantic RED assessment: all 18 ImportMapTest cases failed for the intended reason. Three errored with `Class "Drupal\siwe_login_waap\ImportMapBuilder" not found`. Thirteen exception cases failed because an `Error` was thrown where `InvalidArgumentException` was expected. Two config cases failed `assertFileExists` on the not-yet-shipped `siwe_login_waap.settings.yml`. Nothing passed early, and there were no syntax or bootstrap faults.

## Browser check (headless, DDEV)

HeadlessChrome 154.0.0.0, agent-browser session `waap-connector` (closed at the end). Evidence was captured over CDP (`Log.entryAdded`, `Runtime.consoleAPICalled`, `Network.*`), with every 32-hex string redacted before writing. A throwaway EIP-1193 test wallet was installed with an init script: a random key made in the page, never logged or stored. It uses ethers through the page's own integrity-checked import-map URL.

| Check | Result | Evidence |
|---|---|---|
| Exactly one "Sign in" button, no crypto words | PASS. One button, "Sign in", top right of the socialblue header. No button text matches ethereum/wallet/crypto/web3/metamask/siwe | `browser-verify/waap-connector-1-login.png` |
| Modal shows email, Google, Browser Wallet, WalletConnect | PASS. `#waap-wallet-iframe` from `https://staging.waap.xyz/iframe`, "Sign On" with email, Continue with Google, Wallets (Browser Wallet, WalletConnect), passkey | `browser-verify/waap-connector-2-modal.png` |
| WalletConnect shows the stub message | PASS. A Drupal error message reads "WalletConnect is not available on this site. Use Browser Wallet, email or Google instead." Only the stub file was fetched, and no Reown host was contacted | `browser-verify/waap-connector-3-walletconnect-stub.png` |
| Browser Wallet → nonce → sign → verify → logged in | PASS. `GET /siwe/nonce` 200, then `POST /siwe/verify` 200 `{"success":true,…}`. The browser landed on `/user/9/safe-accounts/create` as `0x737e…26d6`, with body class `user-logged-in` | `browser-verify/waap-connector-4-browser-wallet-logged-in.png` |
| No SRI or console errors | PASS (second, clean run). 0 integrity errors, 0 module-resolution errors, 0 exceptions, 0 failed loads, empty browser log. The only console line is the connector's `[warning] Sign-in did not complete: …WalletConnect is not available…` for the expected refusal. The first run also logged two 404s for default profile images on the logged-in Safe page, which is pre-existing and unrelated | CDP logs (scratch, not committed) |
| Legacy wallet button and libraries absent | PASS. No `#siwe-login-button`, 0 `siwe-login.js` / `siwe-browser-wrapper.js` / `ethers.umd` script tags on the login page, and `window.ethers` undefined. curl on `/user/login` gives 0 matches | DOM eval + curl |

Requested module scripts on the login page: `siwe-login-waap.js`, the six jsDelivr modules, and the stub (on the WalletConnect click). The email-OTP and Google logins were not attempted; they are 19-10's UAT.

## Decision overrides (Tom)

Tom chose this after 19-02: go with option 1 and bundle AppKit; if that does not work, option 2 is acceptable. 19-APPKIT-SPIKE.md's Decision rules out option 1: Reown's community licence is proprietary and not GPL-compatible. So option 2 applies. Where the plan keyed behaviour off "Wallet verdict: fallback-siwe-button", these overrides apply instead. Each is recorded as a deviation below.

## Deviations from Plan

### Overrides from Tom's decision (option 2)

**1. authentication_methods default [email, social, wallet].** The plan's rule is kept: `'wallet'` is dropped when `walletconnect_project_id` is empty or `show_siwe_wallet_button` is TRUE. This is covered by `testWalletMethodFollowsProjectIdAndButton`. Commit `b461f98`.

**2. show_siwe_wallet_button default FALSE.** The plan said TRUE under fallback-siwe-button. The TRUE path ("Use a browser wallet") is still supported and still tested (`testConfigChangeWithoutCacheClear`). Commit `b461f98`.

**3. The three @reown specifiers map to one local stub.** `spike/appkit-stub/walletconnect-unavailable.js` was copied byte-for-byte to `modules/siwe_login_waap/js/`, with sha384 recomputed from the copy. It is stored in a new `local_modules` config key (path, hash, specifiers) plus schema. Commit `b461f98`.

**4. Integrity key equals the absolute URL resolved per request.** `ImportMapBuilder::localEntries()` builds the URL from `scheme://host` + base path + module path. Both alters add the `url.site` cache context, and the page cache already keys by host. This is covered in ImportMapTest (two hosts and base paths) and in ConnectorAttachmentTest (key == `$baseUrl/…`, `url.site` in the response contexts). Commits `b461f98`, `f0318fe`.

**5. Every error shows as an escaped Drupal message** (`Drupal.Message` + `Drupal.checkPlain`, as in c1b1dfa). That includes WaaP errors, nonce/verify refusals and the stub's message. `core/drupal.message` was added to the library dependencies. Commit `f0318fe`.

**6. The connector signs through `window.waap` after an `injected` or `walletconnect` login.** For other login types it uses the `initWaaP()` object. Commit `f0318fe`.

### Auto-fixed issues

**7. [Rule 3 - Blocking] The shared DDEV dev site was broken on arrival.** `html/sites/default/settings.php` had an uncommitted 13-line tail, left by the 19 fresh-install evidence run (`site:install` wrote it into the shared file). It pointed `$databases` at the dropped `web3check` DB and replaced the hash salt. So `/user/login` 302'd to `/core/install.php` and drush couldn't bootstrap. I restored the file to HEAD with `git checkout -- html/sites/default/settings.php`, which needed `chmod u+w` on `sites/default`, set back to 0555 afterwards. The site then answered 200 on DB `db`. A copy of the broken file is in scratch (`settings.php.before-19-09`). The concurrent Phase 22 session shares this site.

**8. [Rule 2 - Missing critical] ES module never aggregated.** JS aggregation is on for the dev site (`preprocess: true`), and core's `JsCollectionGrouper` ignores `attributes`. So the connector file is `preprocess: false`, otherwise its `import` statements could be concatenated into a classic aggregate. Commit `f0318fe`.

**9. [Rule 1 - Bug] The Sign in button was unstyled at the top left of the header.** It showed up in the first browser screenshot. Swapping out the legacy content also dropped `siwe_login/siwe_login_styles`, which holds the `#block-siwe-login` placement CSS. The mount element now keeps that CSS-only library, and the button carries core and Bootstrap button classes. Expected refusals are also logged with `console.warn` rather than `console.error`, so the console stays error-free. The member-facing message is unchanged. Commit `8b450b1`.

**10. [Rule 2] ImportMapBuilder hardening beyond the contract.** It also refuses non-sha384 hashes, relative, protocol-relative, `javascript:` and `data:` URLs, and unsafe local paths (`..`, absolute, non-.js). `toScriptJson` also hex-escapes quotes and apostrophes. The view alter fails closed: it logs and attaches no import map when the config is invalid.

**11. Placed block in ConnectorAttachmentTest.** As the plan asks, setUp reuses the install-placed `siwe_login` block, but moves it to `content` and enables it. stark lacks the region `siwe_login_install()` picks, and `Block::preSave` would leave it disabled. It also asserts there is one block entity.

## DDEV state for 19-10

- **`ddev restart`:** done exactly once, at 20:55:52Z, after `drush en siwe_login_waap` and the block placement. It was needed so `.ddev/.env` reaches the web container (DDEV v1.24.6). `printenv WALLETCONNECT_PROJECT_ID | wc -c` gives 33 (32 characters plus a newline), and `WAAP_ENVIRONMENT` is `staging`. No `config.local.yaml` fallback was needed.
- **SIWE config:** `siwe_login.settings chain_id` is 1, `expected_domain` is `fresh3.ddev.site`, and email verification and the username step are off.
- **Block:** on the dev site, `block.block.siwe_login` was disabled in region `hidden` (old dev-DB state). I moved it to `header` and enabled it with `drush php:eval` (`Block::load('siwe_login')->setRegion('header')->enable()->save()`).
- **Module:** `siwe_login_waap` is enabled. The rendered `/user/login` has 1 import map and `authenticationMethods: ["email","social","wallet"]`, with the project ID present (checked by count only).
- **Test account:** the Browser Wallet check created dev-DB user **uid 9** (`0x737e…26d6`, a random throwaway key). Delete it if a clean user table matters.
- **Clone branch:** the clone stays on **`waap-connector`**, because 19-10's UAT runs the submodule through the path-repo symlink. 19-10 returns it to 1.0.x.

## Threat Flags

None beyond the plan's register. The submodule adds no endpoint. The import map adds a same-origin module URL (the stub), and it is integrity-pinned.

## Known Stubs

- `modules/siwe_login_waap/js/walletconnect-unavailable.js` is intentionally a stub (option 2). WalletConnect in the WaaP modal always fails, with the message "not available on this site". Real WalletConnect needs Tom to accept Reown's licence and to host the AppKit bundle outside the module (19-APPKIT-SPIKE.md option 1).

## Open items for Tom

- **Licence (D-19):** `waap-connector` stays local and unpushed until Tom records the WaaP SDK licence decision. `localnodes_web3.info.yml` is unchanged, because there is no `siwe_login_waap` dependency in production.
- **Graceful degradation:** if the SDK graph fails to load (CDN outage or SRI block), the mount is left with no button. With the default (legacy button hidden), the login page then has no wallet sign-in, though the username/password form still works. Setting `show_siwe_wallet_button` TRUE keeps the legacy path visible.
- **No project ID:** without `WALLETCONNECT_PROJECT_ID`, the default config shows email and Google only, so there is no wallet path unless `show_siwe_wallet_button` is TRUE.

## Self-Check: PASSED

- All 11 submodule files exist on `waap-connector`; the four evidence screenshots exist.
- Clone commits 0d23a24, b461f98, f0318fe, 8b450b1 are ancestors of `waap-connector`; fresh3 09921f1 is an ancestor of HEAD.
- `git ls-remote origin refs/heads/waap-connector` is empty; origin 1.0.x is still 9a53d51; `localnodes_web3.info.yml` unchanged; the project-ID prefix `git grep` empty in both repos.
