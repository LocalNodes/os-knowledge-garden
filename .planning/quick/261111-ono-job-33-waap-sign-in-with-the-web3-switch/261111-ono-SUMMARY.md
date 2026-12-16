---
status: incomplete
---

# Job 33 build — runner and staging pending

2026-11-11. Branch feat/waap-with-web3 from hub main f945812b. Added siwe_login:siwe_login_waap to the optional web3 submodule's dependencies. No install helper/default override was needed: the locked beta9 connector already supplies its complete defaults. With web3 off, this dependency is not requested. No upstream module, composer.lock, entrypoint or update hook change.

Updated the existing exact dependency pin and added a dedicated regression. Before product YAML changed, two assertions failed for the missing connector. Afterwards the web3 unit directory passes 4 tests / 11 assertions. Added platform Kernel/WaapWithWeb3Test: Drupal dependency graph contains WaaP; real module installer enables connector and parent with installed config; upstream parent places the block; real block renderer exposes the WaaP mount, connector library/import map and email/Google settings; password name/pass/submit controls still render; a project ID adds the modal's wallet method. Full localnodes_web3 installation pulls in Open Social, so the kernel boots the focused sign-in subset and loads web3 hooks separately, matching existing web3 kernel practice. It is not a full distribution fresh-install receipt.

SELF-HOST step 2 gains one operator paragraph: switch stays off by default, single Sign in plus retained password form, blank environment uses staging, production selection, project ID only needed for Browser Wallet, QR option unavailable. Adjacent instruction about unspecified settings now allows explicitly documented settings, since WAAP_ENVIRONMENT/WALLETCONNECT_PROJECT_ID are not listed in the minimal example.

## Source answers, checked 2026-11-11

Pinned installed source: composer.lock lines 8019–8029 select drupal/siwe_login 1.0.0-beta9. P is html/modules/contrib/siwe_login/modules/siwe_login_waap/.

- P/config/install/siwe_login_waap.settings.yml:3–22 and its schema: staging; authentication methods email/social/wallet; Google only; project ID empty; legacy button false; readiness timeout 15 seconds. Remaining config pins the SDK import graph/SRI and local WalletConnect stub. Reuse it; copying it into our config would duplicate upstream ownership.
- html/sites/default/settings.php:267–275: overrides are conditional on a nonempty environment variable. Empty/unset WAAP_ENVIRONMENT does not overwrite stored staging. This is different from setting an empty environment directly in Drupal config, which is passed through without validation and is not recommended or claimed to work. Nonempty supported values are staging/production. P/js/siwe-login-waap.js:getWaap passes the configuration to initWaaP.
- P/siwe_login_waap.module:145–184: no project ID is required for email or Google, but an empty ID removes the entire wallet method (both Browser Wallet and WalletConnect). To offer Browser Wallet inside WaaP, the operator must set a real project ID. P/js/walletconnect-unavailable.js and README: the QR WalletConnect path remains intentionally stubbed even with an ID. No dummy/shared key is added.
- P/siwe_login_waap.module and src/SiweLoginBlockPreRender.php: there is no login-form alter. Connector block hooks replace the parent sign-in block's content with a mount; JS creates Sign in. siwe_login.install:_siwe_login_configure_blocks places that block by the existing account menu. It leaves core password form controls alone. Browser execution/real service sign-in is UNVERIFIED here.
- Domain preregistration with human.tech: UNVERIFIED. No domain-registration field, site API key or registration call is present in these connector/config paths, and the official quick start does not specify preregistering a domain. This absence does not prove the hosted service accepts every new origin; the assigned staging domain check must confirm it.
- P/README.md: browser loads human.tech SDK 2.4.2 and pinned dependencies from jsDelivr with SRI; no new server dependency. README says the SDK declares no npm license and asks integrators to check provider terms. This existing upstream note is reported, not changed or turned into a new approval gate.

Provider sources (own pages, checked 2026-11-11): https://docs.waap.human.tech/for-apps/methods/evm documents environment options and the project ID for wallet authentication; https://docs.waap.human.tech/for-apps/start shows browser initialization without a site API key or a domain registration step. Those current pages supplement the pinned module source; they are not a beta9 end-to-end test.

## Unchanged member wording for a later plain-words pass

- The Browser Wallet label and QR stub refusal (WalletConnect is not available; use Browser Wallet, email or Google).
- The blocked-window error refers to a privacy shield, browser extension and wallet; the generic incomplete sign-in error names WaaP.
- Upstream SIWE errors can refer to network settings or Ethereum and the standard signing message uses Ethereum account. Review on the actual flow before deciding exact replacements; no translation/copy/SDK patch in this job.
- The connector's own hook_help says a browser wallet is available with an ID, while README's broad wording does not explain the no-ID filter. Operator docs here explain the actual filter; an upstream documentation correction can be considered separately.

Local checks: web3 units 4/11, complete platform unit directory 390/5,222 all pass; new kernel PHP syntax and scoped whitespace pass. Host PHP has no PDO drivers, so no local kernel execution or browser render is claimed. Runner unit/kernel, Claude review and staging remain pending. Existing pause handoffs/inbox are preserved uncommitted and are not part of this build commit.
