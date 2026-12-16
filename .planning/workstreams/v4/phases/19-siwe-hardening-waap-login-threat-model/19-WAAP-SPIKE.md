# 19-02 WaaP spike: import-map SRI loader (A13, D-09, D-10)

Run 2026-11-04 by the 19-02 executor, from `spike/` served at `http://127.0.0.1:8765` (and `http://localhost:8765` for run (b)) with `python3 -m http.server`, driven by `agent-browser` 0.38.1. Console and log evidence for runs (a), (c) and (d) was captured over CDP (`Log.entryAdded`, `Runtime.consoleAPICalled`, `Network.requestWillBeSent`, cache disabled), because Chrome reports SRI failures as browser log entries, which `agent-browser console` does not show.

## Short version

The pinned WaaP 2.4.2 `/evm` entry loads through an import map with an `integrity` entry for each of its six modules. Its `login()` opens the full WaaP "Sign On" chooser modal in the staging iframe, so A13 holds. Chrome blocks the graph when the entry hash is wrong, and also when the hash of a relative chunk is wrong. The modal's wallet option shows up when a Reown ID is passed. Its WalletConnect path then fails: it lazily imports `@reown/appkit`, an unbundled package graph that the import map can't pin. So the existing SIWE wallet button stays beside the WaaP button (D-10).

The four verdicts, each recorded once below: the graph verdict is **evm**, SRI enforcement is **enforced**, transitive SRI is **enforced** (both on HeadlessChrome 154.0.0.0), and the wallet verdict is **fallback-siwe-button**.

## Approved version

`@human.tech/waap-sdk` **2.4.2**, pinned exactly. Tom approved version 2.4.2 at the Task 1 package-legitimacy gate. The SDK is loaded only from jsDelivr at runtime; nothing was npm-installed.

## Module graph (static, all integrity-covered)

Every hash was recomputed this session (2026-11-04) with `curl -sf URL | openssl dgst -sha384 -binary | openssl base64 -A`. All six match 19-RESEARCH.md and 19-WAITING-FOR-TOM.md. The graph was walked by following every static `import ... from` in each file. The only bare specifiers are `ethers` (in `evm-dDrPUbNZ.mjs`) and `events` (in `evm-dDrPUbNZ.mjs` and `UIMessageManager-BSJdvCEF.mjs`), and both are mapped. `ethers.min.js` and `eventemitter3.esm.min.js` have no imports.

| Module URL | sha384 | Bytes | Role |
|---|---|---|---|
| `https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm.mjs` | `sha384-idjcCz8DdvvgqijqZoqA0K9VcelmvlHJzxB6Fu4p4gpjyDojbpS/TZsyFRh1SSeB` | 332 | Entry, mapped from `@human.tech/waap-sdk/evm`; re-exports `initWaaP` |
| `https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm-dDrPUbNZ.mjs` | `sha384-ezp0qySbXuWF3n8YWfw9Xglj7QM834eit2vYYKll+MegI3ILC6A6xqOb4HWWquyB` | 18857 | Relative static chunk: EIP-1193 provider, `login()`, wallet switch |
| `https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/UIMessageManager-BSJdvCEF.mjs` | `sha384-Nuu4nf4NKohpkyzt0lwoQEJoWIVJaGVyKf3/Qy+aMyJw5A8CL6SheXyP7pDD14UJ` | 29324 | Relative static chunk: iframe creation and messaging (`staging.waap.xyz` / `waap.xyz`) |
| `https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/WalletConnect-DXiTxC-F.mjs` | `sha384-fUeyc0zgcW/pYJni19zsYxluNt7n6bANW5/qvj3NSkKzzPCqFOnBJOX03PnM3DSu` | 2319 | Relative static chunk: WalletConnect wrapper. Lazily imports `@reown/appkit`, `@reown/appkit/networks` and `@reown/appkit-adapter-ethers` (all unmapped) |
| `https://cdn.jsdelivr.net/npm/ethers@6.16.0/dist/ethers.min.js` | `sha384-PicbCmDr1lZqvqvORN2RLnN+vPECUYb+3jCgn6E1UW204KAue5BbAmv1WOfSuPzZ` | 517594 | Mapped from `ethers` (self-contained ESM) |
| `https://cdn.jsdelivr.net/npm/eventemitter3@5.0.1/dist/eventemitter3.esm.min.js` | `sha384-yWyqICE0B+0JptfZu5xqCqPZevRKqhmHnoTy0uhfE+uj5S6cjZQRv41o+XhQyb68` | 2891 | Mapped from `events` (exports `EventEmitter` and `default`) |

A4 holds: `eventemitter3` satisfies the SDK's `import { EventEmitter } from "events"` at runtime. The graph initialised, and `initWaaP()` and `login()` ran without errors.

## Graph verdict

Graph verdict: evm

The `/evm` entry is enough. The root `index.mjs` graph (with `ui-*.mjs`, `@wallet-standard/app` and the Solana provider) is **not** needed. In 2.4.2, `/evm`'s `initWaaP` is `A=(e={})=>k(e,'tap')`, and its `login()` renders the same chooser modal that the docs show for the root entry: email, Google, passkey and, with a project ID, Wallets. So A13 is confirmed.

## Run (a): email/social only, passing page

- **Page:** `http://127.0.0.1:8765/waap-importmap.html` (no `?wc=`, so `authenticationMethods=['email','social']`)
- **Browser:** HeadlessChrome 154.0.0.0 (`Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36`)
- **Result: PASS.** The module graph loaded, Sign in called `initWaaP({environment:'staging', ...}).login()`, and the iframe `#waap-wallet-iframe` appeared with src `https://staging.waap.xyz/iframe`, visible at 380x338 and showing the "Sign On" modal. `login()` stayed pending, waiting for the user, as expected. There were no "Failed to resolve module specifier" errors and no integrity errors.
- **Console (verbatim, CDP):**
  ```
  [log] [spike] module graph loaded; initWaaP is function
  [log] [spike] authenticationMethods=["email","social"] walletConnectProjectId=absent
  [log] [spike] initWaaP returned provider
  ```
- **Browser log entries:** `[error/network] Failed to load resource: the server responded with a status of 404 (File not found) @ http://127.0.0.1:8765/favicon.ico`. This is the only entry, and it's harmless.
- **Exceptions / failed loads:** none.
- **Requested URLs (main frame):**
  ```
  Document http://127.0.0.1:8765/waap-importmap.html
  Script   https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm.mjs
  Script   https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/UIMessageManager-BSJdvCEF.mjs
  Script   https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm-dDrPUbNZ.mjs
  Script   https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/WalletConnect-DXiTxC-F.mjs
  Script   https://cdn.jsdelivr.net/npm/eventemitter3@5.0.1/dist/eventemitter3.esm.min.js
  Script   https://cdn.jsdelivr.net/npm/ethers@6.16.0/dist/ethers.min.js
  Other    http://127.0.0.1:8765/favicon.ico
  Document https://staging.waap.xyz/iframe
  ```
- **Screenshot:** `spike/screenshots/run-a-email-social.png`

## Run (b): wallet option, `?wc=<WC_ID>` (Reown ID from `.ddev/.env`)

The Reown ID was passed only in the browser URL. Every agent-browser output line was piped through a redaction filter, so the value appears below as `<WC_ID>` and is in no file.

- **Pages:** `http://127.0.0.1:8765/waap-importmap.html?wc=<WC_ID>` and `http://localhost:8765/waap-importmap.html?wc=<WC_ID>`
- **Browser:** HeadlessChrome 154.0.0.0 (same UA as run (a)), with no wallet extension installed
- **Modal:** on both origins, the modal now shows a **Wallets** section with "Browser Wallet" and "WalletConnect" buttons (`spike/screenshots/run-b-wallet-modal.png`).
- **WalletConnect button (both origins): FAILS on module resolution.** The console showed, verbatim apart from redaction and agent-browser's own truncation:
  ```
  [error] Failed to initialize WalletConnect provider: {stack: "TypeError: Failed to resolve module specifier '@re…p.html?wc=<WC_ID>:79:22)", message: "Failed to resolve module specifier '@reown/appkit'"}
  [error] [spike] signin error: Cannot read properties of null (reading 'open')
  ```
  `login()` rejected because `walletConnectProvider` stayed `null` after the failed `import("@reown/appkit")`. No request ever went to a Reown or WalletConnect host, so the browser never got as far as Reown's domain allowlist (see the note below). Screenshot: `spike/screenshots/run-b-walletconnect-click.png`.
- **Browser Wallet button (localhost origin): no extra modules loaded.** `login()` resolved to `injected` and no new module was requested. With no extension present (`window.ethereum` was `undefined`), the SDK's `case 'injected': r && setupInjectedWallet(r)` skipped setup, and `eth_requestAccounts` returned `[]`. A real injected signature (MetaMask) is untested here; it needs a headed browser with an extension. Screenshot: `spike/screenshots/run-b-localhost-browser-wallet.png`.
- **Requested module URLs:** the same six jsDelivr modules as run (a), plus `https://staging.waap.xyz/iframe`. Clicking WalletConnect requested **no** further module, because the bare `@reown/appkit` specifier failed before any fetch.
- **Lazily needed modules, and whether they can be pinned.** The WalletConnect chunk imports `@reown/appkit`, `@reown/appkit/networks` and `@reown/appkit-adapter-ethers`, all 1.8.22 per the SDK's dependencies. None of them can be pinned as a single static file:
  - `@reown/appkit@1.8.22`: the ESM entry `dist/esm/exports/index.js` imports `../src/client/appkit.js`, `../src/utils/index.js`, `./constants.js` and the bare `@reown/appkit-controllers`. The package has 43 unbundled ESM files under `dist/esm`. `src/client/appkit.js` and `appkit-base-client.js` add the bare `@reown/appkit-common`, `@reown/appkit-utils`, `@reown/appkit-wallet`, `@reown/appkit-wallet/utils`, `@reown/appkit-ui` and `@walletconnect/universal-provider`.
  - `@reown/appkit-adapter-ethers@1.8.22`: `dist/esm/src/index.js` imports the bare `@reown/appkit-utils/ethers`.
  - `@reown/appkit-controllers` depends on `viem`, `valtio` and `@walletconnect/universal-provider`, among others.
  - Mapping all of this would mean hundreds of integrity-pinned files across about ten packages, some of them (`viem`, `valtio`, `lit` via appkit-ui) large graphs of their own. That's out of scope for D-09's "static, content-hashed SDK files" and isn't attempted here.

Wallet verdict: fallback-siwe-button

Why: `in-modal` requires the wallet option to work with every lazily imported module pinned and hashed, and the WalletConnect path's `@reown/appkit` graph can't be pinned (see above). If `wallet` were enabled in `authenticationMethods`, members would see a WalletConnect button that throws. So per D-10, 19-09 keeps `authenticationMethods=['email','social']`, and the existing siwe_login wallet button stays beside the WaaP button. The in-modal "Browser Wallet" (injected) path needs no extra modules and could be revisited later. That would need a real-extension UAT and a way to show Browser Wallet without WalletConnect, and the 2.4.2 SDK has no such option: its login-method list is `waap | human | injected | walletconnect`, and `'wallet'` turns on both.

**Reown allowlist note (not pending):** the Reown Cloud domain allowlist was never exercised on either origin. The failure is an unresolvable module specifier in the browser, which happens before any Reown network call. The verdict therefore doesn't depend on whether Tom allowlisted `http://127.0.0.1:8765` or `http://localhost:8765`. The allowlist only matters if a later plan bundles or maps the appkit graph.

**A6:** the external-wallet section appears only when `wallet` is in `authenticationMethods`. Under the documented contract that also needs `walletConnectProjectId`, which this page passes only with `?wc=`. Whether `wallet` without a project ID shows Browser Wallet alone is untested, and moot under the fallback verdict.

## Run (c): SRI negative control, entry module

- **Page:** `http://127.0.0.1:8765/waap-importmap-badsri.html`. It is identical to the passing page except for the title and **one** integrity value: `evm.mjs` was given eventemitter3's hash (`sha384-yWyq…yb68`).
- **Browser:** HeadlessChrome 154.0.0.0 (same UA)
- **Result: BLOCKED (enforced).** The module script never ran (`moduleLoaded=false`, status "module graph not loaded"). Clicking Sign in did nothing, because the handler is registered by the blocked module script. There were **0** iframes and **0** waap.xyz iframes.
- **Browser log (verbatim, CDP):**
  ```
  [error/security] Failed to find a valid digest in the 'integrity' attribute for resource 'https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm.mjs' with computed SHA-384 integrity 'idjcCz8DdvvgqijqZoqA0K9VcelmvlHJzxB6Fu4p4gpjyDojbpS/TZsyFRh1SSeB'. The resource has been blocked. @ http://127.0.0.1:8765/waap-importmap-badsri.html
  [error/network] Failed to load resource: the server responded with a status of 404 (File not found) @ http://127.0.0.1:8765/favicon.ico
  ```
  (The CDP `Log.enable` replay listed the SRI line a second time, because the page was also opened once before the CDP capture.)
- **Console:** `[error] [spike] window error: [object Event]` (the module script element's error event)
- **Requested URLs:**
  ```
  Document http://127.0.0.1:8765/waap-importmap-badsri.html
  Script   https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm.mjs
  ```
  Nothing past the entry was fetched.
- **Screenshot:** `spike/screenshots/run-c-badsri-entry.png`

SRI enforcement: enforced (HeadlessChrome 154.0.0.0)

## Run (d): SRI negative control, relative transitive chunk

- **Page:** `http://127.0.0.1:8765/waap-importmap-badsri-chunk.html`. It is identical to the passing page except for the title and **one** integrity value. The changed value belongs to the relative static chunk `./evm-dDrPUbNZ.mjs`, which `evm.mjs` imports and which is keyed by its absolute resolved URL `https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm-dDrPUbNZ.mjs`. It was given ethers' hash (`sha384-Picb…uPzZ`). The entry hash is untouched.
- **Browser:** HeadlessChrome 154.0.0.0 (same UA)
- **Result: BLOCKED (enforced).** The entry and its sibling modules were fetched. The corrupted chunk failed its integrity check, and the whole graph was rejected (`moduleLoaded=false`). There were **0** waap.xyz iframes after clicking Sign in.
- **Browser log (verbatim, CDP):**
  ```
  [error/security] Failed to find a valid digest in the 'integrity' attribute for resource 'https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm-dDrPUbNZ.mjs' with computed SHA-384 integrity 'ezp0qySbXuWF3n8YWfw9Xglj7QM834eit2vYYKll+MegI3ILC6A6xqOb4HWWquyB'. The resource has been blocked. @ http://127.0.0.1:8765/waap-importmap-badsri-chunk.html
  [error/network] Failed to load resource: the server responded with a status of 404 (File not found) @ http://127.0.0.1:8765/favicon.ico
  ```
- **Console:** `[error] [spike] window error: [object Event]`
- **Requested URLs:**
  ```
  Document http://127.0.0.1:8765/waap-importmap-badsri-chunk.html
  Script   https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm.mjs
  Script   https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/UIMessageManager-BSJdvCEF.mjs
  Script   https://cdn.jsdelivr.net/npm/@human.tech/waap-sdk@2.4.2/dist/evm-dDrPUbNZ.mjs
  Script   https://cdn.jsdelivr.net/npm/eventemitter3@5.0.1/dist/eventemitter3.esm.min.js
  Other    http://127.0.0.1:8765/favicon.ico
  ```
- **Screenshot:** `spike/screenshots/run-d-badsri-chunk.png`

SRI transitive: enforced (HeadlessChrome 154.0.0.0)

This proves that integrity entries keyed by a chunk's absolute resolved URL are matched and enforced for relative imports that don't go through `imports`. 19-09's config must keep each key exactly equal to the URL the browser resolves.

## Browser floor (for THREAT-MODEL.md, 19-07)

Import-map `integrity` is supported from Chrome 127, Firefox 138 and Safari 18 or 18.4 (sources disagree). Older browsers parse the import map but silently ignore the `integrity` key, so the SDK loads there with no SRI. Enforcement was proven here only on HeadlessChrome 154. Firefox and Safari were not tested in this spike.

## A5: does WaaP staging accept the dev origin?

Yes, at least up to the modal. `staging.waap.xyz/iframe` loaded, and the full Sign On modal rendered for both `http://127.0.0.1:8765` and `http://localhost:8765`, with no origin rejection in the console. Inside the iframe, run (b) showed requests to `auth-server.azure-staging.silk-protector.com` (`/api/auth/social/providers`, `/api/auth/get-session`, both 200) and to `staging.waap.xyz/cookies-error?_rsc=…` (200). The cookies-error route may point to third-party-cookie limits in headless Chrome; it didn't stop the modal from rendering. No email OTP or Google login was completed: that needs a human and is 19-10's UAT. So acceptance of the origin for a *completed* login is still unproven.

## Threat-model inputs (for 19-07)

- T-19-04 / T-19-31 / T-19-43: mitigated on Chrome 127+, shown by runs (c) and (d).
- T-19-06 (WaaP iframe origin `staging.waap.xyz` / `waap.xyz`): SRI can't cover it. The iframe also loads `eu-assets.i.posthog.com` analytics, `vercel.live` feedback and the `auth-server.azure-staging.silk-protector.com` auth backend. These are third-party origins inside WaaP's trust boundary.
- Browser floor: as above. Older browsers load the SDK unverified.

## Files

- `spike/waap-importmap.html`: the passing page. The Reown ID is read from `?wc=` at runtime and is never in the file.
- `spike/waap-importmap-badsri.html`: run (c), wrong entry hash
- `spike/waap-importmap-badsri-chunk.html`: run (d), wrong chunk hash
- `spike/screenshots/*.png`: the five screenshots referenced above

## Reproduce

```bash
python3 -m http.server 8765 --bind 127.0.0.1 --directory .planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/spike &
agent-browser --session waap-spike open http://127.0.0.1:8765/waap-importmap.html
agent-browser --session waap-spike find text "Sign in" click
# SRI errors are browser Log entries: capture them over CDP (Log.enable), not with `agent-browser console`.
```
