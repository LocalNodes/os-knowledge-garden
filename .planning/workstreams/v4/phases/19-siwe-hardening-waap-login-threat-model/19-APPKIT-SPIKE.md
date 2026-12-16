# 19-02 extension: bundling Reown AppKit for the WaaP WalletConnect button

Run 2026-11-04 by an orchestrated subagent, extending `19-WAAP-SPIKE.md` (19-02). Tom's instruction: go with option 1 and bundle AppKit; if that does not work, option 2 is acceptable.

## Verdict

Bundling AppKit works, but its licence is a Tom gate. An esbuild bundle of `@reown/appkit`, `@reown/appkit/networks` and `@reown/appkit-adapter-ethers` 1.8.22 (136 content-hashed ESM files, with `ethers` served by the existing pinned import-map entry) loads through the import map with an `integrity` entry for every file. On both `http://127.0.0.1:8765` and `http://localhost:8765`, clicking WalletConnect in the WaaP modal opened AppKit's "Connect Wallet" view and then a live QR code. There were no module, SRI or Reown allowlist errors. Browser Wallet with an injected test wallet resolved `injected`, and a SIWE-style signature through `window.waap` recovered to the wallet address. Corrupting one bundle hash blocked WalletConnect with Chrome's SRI error, both for the entry file and for a transitive chunk. The cost is size: a WalletConnect click fetches **70 files, 3.37 MB minified (914 KB gzip)**. That is over the ~2 MB guide, but it loads only on that click, never on page load, and it is AppKit's normal footprint, so I judged it acceptable. **The licence is the real blocker:** all 10 `@reown/*` and 5 `@walletconnect/*` core packages are under Reown's proprietary community licence. That licence is non-sublicensable and assigns derivative works to Reown (a re-bundle plausibly is one). It also requires Reown's network, caps free use at 500 monthly active users and has a confidentiality clause. None of that is compatible with GPL-2.0+, so the bundle cannot ship in `siwe_login_waap` on drupal.org, and even a cleared bundle would need hosting outside the module repo (D-09). A licence-clean option-2 stub was also built and tested: Browser Wallet works and WalletConnect fails with a clear message. Tom decides between them.

AppKit verdict: bundled-in-modal

## Tom gates

1. **Licence (blocking for drupal.org).** Decide whether the Reown/WalletConnect Community License is acceptable for LocalNodes, and where the bundle would live (not the GPL module repo). If not, use the option-2 stub (licence-clean), or keep the SIWE wallet button (19-02's fallback), or seek written permission from Reown. Section 2(a) also requires the notice "Portions © 2025 Reown, Inc. All Rights Reserved" and a copy of the licence wherever it is distributed.
2. **Commercial cap.** Above 500 monthly active wallet users or 2.5M RPC calls, the licence requires a paid Reown commercial licence (section 3). This applies per Reown project ID, so it applies to any instance that enables WalletConnect.
3. **Reown allowlist: not triggered.** Reown's API answered 200 for both `http://127.0.0.1:8765` and `http://localhost:8765` (`appkit/v1/config`, `project-limits`, `getWallets`), and `verify.walletconnect.org/v3/attestation` was requested with the page origin. No 403 and no "origin not allowed". A production hostname may still need adding in Reown Cloud; that check belongs to the real-site UAT.

## What the WaaP chunk imports

`WalletConnect-DXiTxC-F.mjs` (sha384 re-checked: `fUeyc0zgcW/pYJni19zsYxluNt7n6bANW5/qvj3NSkKzzPCqFOnBJOX03PnM3DSu`) has no static imports. It makes three dynamic imports and uses these names:

| Specifier | Names used |
|---|---|
| `@reown/appkit` | `createAppKit` |
| `@reown/appkit/networks` | `mainnet`, `sepolia`, `optimism`, `arbitrum`, `optimismGoerli`, `polygon`, `gnosis`, `avalanche`, `aurora`, `fantom`, `base`, `celo` |
| `@reown/appkit-adapter-ethers` | `EthersAdapter` (constructed with no arguments) |

On the returned AppKit instance, WaaP's `evm-dDrPUbNZ.mjs` and the chunk call `open({view:'Connect'})`, `getIsConnectedState()`, `subscribeAccount(cb)`, `getWalletProvider()` and `disconnect()`. All 12 network names and `createAppKit` / `EthersAdapter` are exported by the 1.8.22 build. The SDK's `package.json` pins `"@reown/appkit": "1.8.22"` and `"@reown/appkit-adapter-ethers": "1.8.22"` exactly.

## Licences

Every package that contributes code to the bundle, from esbuild's metafile. The `license` field is quoted verbatim from each installed `package.json`. `npm view <pkg>@<ver> license` was run for every `@reown/*` and `@walletconnect/*` package in the bundle (the 15 restricted ones and the 16 MIT `@walletconnect/*` helpers) and matched in every case. Every shipped licence file was opened and matched its `license` field. The only file whose wording is not the standard text is `dijkstrajs`' LICENSE.md, which says "Licensed under the MIT license" by reference.

### Restricted (proprietary community licence)

All 10 `@reown/*` files are byte-identical (sha256 `8a03655101876925…`, "REOWN COMMUNITY LICENSE AGREEMENT", release date 25 August 2025). All 5 `@walletconnect/*` files are byte-identical (sha256 `1cb6f8cfe21f54ab…`, "WALLETCONNECT COMMUNITY LICENSE AGREEMENT", release date 20 August 2025), and differ from the Reown text only in product names. Copies are in `spike/appkit/LICENSE-reown-community.md` and `spike/appkit/LICENSE-walletconnect-community.md`.

| Package | Version | `license` field | Licence file |
|---|---|---|---|
| `@reown/appkit` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@reown/appkit-adapter-ethers` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@reown/appkit-common` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@reown/appkit-controllers` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@reown/appkit-pay` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@reown/appkit-polyfills` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@reown/appkit-scaffold-ui` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@reown/appkit-ui` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@reown/appkit-utils` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@reown/appkit-wallet` | 1.8.22 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@walletconnect/core` | 2.23.7 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@walletconnect/sign-client` | 2.23.7 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@walletconnect/types` | 2.23.7 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@walletconnect/universal-provider` | 2.23.7 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |
| `@walletconnect/utils` | 2.23.7 | `"SEE LICENSE IN LICENSE.md"` | LICENSE.md |

Clauses that matter here, verbatim from the Reown text:

- **1(a) Grant:** "a perpetual (subject to Section 8(b) Termination), non-exclusive, non-transferable (subject to Section 11(c) Assignment), non-sublicensable, and worldwide license under Our intellectual property rights to use, display, copy, transmit, distribute, modify, adapt, and create derivative works of the AppKit Items."
- **1(c) Modification:** "We own all right, title and interest to the intellectual property rights … to any modification to or derivative work of the AppKit Items that You may develop, and you hereby assign any and all such rights to such modifications and derivative works to Us". 1(c)(i) adds: "You must cause any modified files to carry prominent notices stating that You changed the files. … You also agree to provide the source and binary code of any such modifications and derivative works to Us".
- **2(a) Distribution:** "You must (i) include the following copyright notice in the notices or readme.txt of the product, or the about section of the website for the services: "Portions © 2025 Reown, Inc. All Rights Reserved" ; (ii) provide a copy of this License Agreement with any applications or wallets containing such AppKit Items or that are required for the use thereof; and (iii) applicable logo and branding."
- **2(b) Network:** "all use, distribution or derivatives works of the AppKit Items must connect to the proprietary Reown gateway infrastructure … unless we explicitly approve you doing otherwise."
- **3 Limited commercial use:** "Monthly RPC limit of 2,500,000" and "Monthly MAU limit of 500". Above these, "You must enter into and pay applicable fees and charges for a commercial license."
- **7 Confidentiality:** "You acknowledge that the AppKit Items incorporate nonpublic confidential and proprietary information … You will keep the Confidential Information in the strictest confidence".
- **11(a) Amendment:** "This License may be amended by Us on a prospective basis".

Why it conflicts with GPL-2.0+: GPL-2.0 section 6 forbids imposing "any further restrictions on the recipients' exercise of the rights granted herein". A non-sublicensable grant, rights assignment, mandatory network use and usage caps are all further restrictions. Shipping the bundle beside GPL code as a separately licensed library might be arguable, but it is not something drupal.org would host.

### Permissive (everything else)

MIT, Apache-2.0, BSD-3-Clause, ISC and 0BSD only. Nothing here restricts redistribution. Apache-2.0 and BSD require keeping their notices; esbuild wrote the in-source licence comments to the `*.LEGAL.txt` files beside the chunks.

| Package | Version | `license` field | Licence file shipped |
|---|---|---|---|
| `(vendored)` | @lit_reactive-element@2.0.4/node_modules/@lit/reactive-element | (none; Lit, BSD-3-Clause) | (none shipped) |
| `(vendored)` | lit-element@4.0.6/node_modules/lit-element | (none; Lit, BSD-3-Clause) | (none shipped) |
| `(vendored)` | lit-html@3.1.4/node_modules/lit-html | (none; Lit, BSD-3-Clause) | (none shipped) |
| `@adraffy/ens-normalize` | 1.10.1 | "MIT" | LICENSE |
| `@adraffy/ens-normalize` | 1.11.1 | "MIT" | LICENSE |
| `@base-org/account` | 2.4.0 | "Apache-2.0" | LICENSE |
| `@coinbase/wallet-sdk` | 4.3.6 | "Apache-2.0" | LICENSE |
| `@lit/reactive-element` | 2.1.2 | "BSD-3-Clause" | LICENSE |
| `@msgpack/msgpack` | 3.1.3 | "ISC" | LICENSE |
| `@noble/ciphers` | 1.3.0 | "MIT" | LICENSE |
| `@noble/curves` | 1.8.0 | "MIT" | LICENSE |
| `@noble/curves` | 1.9.1 | "MIT" | LICENSE |
| `@noble/curves` | 1.9.7 | "MIT" | LICENSE |
| `@noble/hashes` | 1.4.0 | "MIT" | LICENSE |
| `@noble/hashes` | 1.7.0 | "MIT" | LICENSE |
| `@noble/hashes` | 1.8.0 | "MIT" | LICENSE |
| `@phosphor-icons/webcomponents` | 2.1.5 | "MIT" | LICENSE |
| `@safe-global/safe-apps-provider` | 0.18.6 | "MIT" | (none shipped) |
| `@safe-global/safe-apps-sdk` | 9.1.0 | "MIT" | (none shipped) |
| `@safe-global/safe-gateway-typescript-sdk` | 3.23.1 | "MIT" | LICENSE.md |
| `@scure/base` | 1.2.6 | "MIT" | LICENSE |
| `@scure/bip32` | 1.7.0 | "MIT" | LICENSE |
| `@scure/bip39` | 1.6.0 | "MIT" | LICENSE |
| `@walletconnect/environment` | 1.0.1 | "MIT" | LICENSE |
| `@walletconnect/events` | 1.0.1 | "MIT" | LICENSE |
| `@walletconnect/heartbeat` | 1.2.2 | "MIT" | LICENSE |
| `@walletconnect/jsonrpc-http-connection` | 1.0.8 | "MIT" | LICENSE |
| `@walletconnect/jsonrpc-provider` | 1.0.14 | "MIT" | LICENSE |
| `@walletconnect/jsonrpc-types` | 1.0.4 | "MIT" | LICENSE |
| `@walletconnect/jsonrpc-utils` | 1.0.8 | "MIT" | LICENSE |
| `@walletconnect/jsonrpc-ws-connection` | 1.0.16 | "MIT" | LICENSE |
| `@walletconnect/keyvaluestorage` | 1.1.1 | "MIT" | LICENSE |
| `@walletconnect/logger` | 3.0.2 | "MIT" | LICENSE |
| `@walletconnect/relay-api` | 1.0.11 | "MIT" | LICENSE |
| `@walletconnect/relay-auth` | 1.1.0 | "MIT" | LICENSE |
| `@walletconnect/safe-json` | 1.0.2 | "MIT" | LICENSE |
| `@walletconnect/time` | 1.0.2 | "MIT" | LICENSE |
| `@walletconnect/window-getters` | 1.0.1 | "MIT" | LICENSE |
| `@walletconnect/window-metadata` | 1.0.1 | "MIT" | LICENSE |
| `abitype` | 1.0.6 | "MIT" | LICENSE |
| `abitype` | 1.2.3 | "MIT" | LICENSE |
| `abitype` | 1.3.0 | "MIT" | LICENSE |
| `base-x` | 5.0.1 | "MIT" | LICENSE.md |
| `base64-js` | 1.5.1 | "MIT" | LICENSE |
| `big.js` | 6.2.2 | "MIT" | LICENCE.md |
| `blakejs` | 1.2.1 | "MIT" | LICENSE |
| `bs58` | 6.0.0 | "MIT" | LICENSE |
| `buffer` | 6.0.3 | "MIT" | LICENSE |
| `clsx` | 1.2.1 | "MIT" | license |
| `cross-fetch` | 3.2.0 | "MIT" | LICENSE |
| `dayjs` | 1.11.13 | "MIT" | LICENSE |
| `destr` | 2.0.5 | "MIT" | LICENSE |
| `detect-browser` | 5.3.0 | "MIT" | LICENSE |
| `dijkstrajs` | 1.0.3 | "MIT" | LICENSE.md |
| `encode-utf8` | 1.0.3 | "MIT" | (none shipped) |
| `eventemitter3` | 5.0.1 | "MIT" | LICENSE |
| `events` | 3.3.0 | "MIT" | LICENSE |
| `idb-keyval` | 6.2.1 | "Apache-2.0" | LICENCE |
| `ieee754` | 1.2.1 | "BSD-3-Clause" | LICENSE |
| `isows` | 1.0.7 | "MIT" | LICENSE |
| `lit` | 3.3.0 | "BSD-3-Clause" | LICENSE |
| `lit-element` | 4.2.2 | "BSD-3-Clause" | LICENSE |
| `lit-html` | 3.3.3 | "BSD-3-Clause" | LICENSE |
| `multiformats` | 9.9.0 | "(Apache-2.0 AND MIT)" | LICENSE-APACHE,LICENSE-MIT |
| `ox` | 0.14.59 | "MIT" | LICENSE |
| `ox` | 0.6.9 | "MIT" | LICENSE |
| `ox` | 0.9.3 | "MIT" | LICENSE |
| `preact` | 10.24.2 | "MIT" | LICENSE |
| `proxy-compare` | 3.0.1 | "MIT" | LICENSE |
| `qrcode` | 1.5.3 | "MIT" | license |
| `tslib` | 1.14.1 | "0BSD" | LICENSE.txt |
| `uint8arrays` | 3.1.1 | "MIT" | (none shipped) |
| `unstorage` | 1.17.6 | "MIT" | LICENSE |
| `valtio` | 2.1.7 | "MIT" | LICENSE |
| `viem` | 2.57.16 | "MIT" | LICENSE |
| `ws` | 7.5.13 | "MIT" | LICENSE |
| `zod` | 3.22.4 | "MIT" | LICENSE |
| `zustand` | 5.0.3 | "MIT" | LICENSE |

The three "(vendored)" rows are copies of Lit (`@lit/reactive-element` 2.0.4, `lit-element` 4.0.6, `lit-html` 3.1.4) that `@phosphor-icons/webcomponents` ships inside its own `dist/`. Lit is BSD-3-Clause. `@safe-global/safe-apps-provider`, `@safe-global/safe-apps-sdk`, `encode-utf8` and `uint8arrays` declare MIT but ship no licence file.

## The bundle

- **Built with:** node v24.21.0, esbuild 0.28.2, npm lockfile in `spike/appkit/package-lock.json` (with `package.json`). The hashes only reproduce with that lockfile and esbuild version.
- **Total:** 136 `.js` files, 4,411,804 bytes (1,252,622 gzip). The static closure of the three entries is 21 files, 2,692,749 bytes. One WalletConnect click through to the QR view fetched **70 files, 3,371,917 bytes (913,607 gzip, 723,062 brotli)**. The other 66 files (email, socials, swaps, onramp, Coinbase, Base and Safe SDKs, more icons) are lazy and were not fetched in these runs, but they still have integrity entries.
- **`ethers` stays external.** The adapter imports 11 names from bare `ethers` (`JsonRpcProvider`, `formatEther`, `getAddress`, `BrowserProvider`, `Contract`, `JsonRpcSigner`, `formatUnits`, `hexlify`, `isHexString`, `parseUnits`, `toUtf8Bytes`). `ethers@6.16.0/dist/ethers.min.js` exports all of them, so the existing pinned import-map entry serves it and the adapter worked at runtime. Nothing else in the bundle is external.
- **Why it is big:** AppKit bundles viem 2.57.16 and three copies of `ox` (0.6.9, 0.9.3, 0.14.59), Coinbase Wallet SDK 4.3.6, Base Account SDK 2.4.0, the Lit-based UI and 70 Phosphor icon chunks, even with the ethers adapter.
- **Network surface (for CSP):** the bundle talks to `api.web3modal.org`, `pulse.walletconnect.org` (analytics), `verify.walletconnect.org` (a document frame), `fonts.reown.com`, and `wss://relay.walletconnect.org`. A Drupal CSP would need `connect-src`, `frame-src` and `font-src` entries for these.
- **Empty chunks:** esbuild emitted six 0-byte chunks (split points). They hash to the empty-input sha384 and are fetched and checked like any other file.

### Rebuild

```bash
mkdir appkit-build && cd appkit-build
npm init -y
npm i --ignore-scripts @reown/appkit@1.8.22 @reown/appkit-adapter-ethers@1.8.22 ethers@6.16.0 esbuild
# (or: copy spike/appkit/package.json + package-lock.json here and run `npm ci --ignore-scripts`)
node /path/to/build.mjs "$PWD" "$PWD/../appkit-out"
```

`ethers@6.16.0` is in the install line because it is the adapter's peer dependency (it is not bundled). `build.mjs`, verbatim (it lives outside the package dir and loads esbuild from the build dir):

```js
// node build.mjs <build-dir> <out-dir>
import { createRequire } from 'node:module';
import path from 'node:path';
const [buildDir, outDir] = process.argv.slice(2);
const require = createRequire(path.join(buildDir, 'package.json'));
const esbuild = require('esbuild');
const r = await esbuild.build({
  absWorkingDir: buildDir,
  entryPoints: {
    'appkit': '@reown/appkit',
    'appkit-networks': '@reown/appkit/networks',
    'appkit-adapter-ethers': '@reown/appkit-adapter-ethers',
  },
  bundle: true, splitting: true, format: 'esm', minify: true, platform: 'browser',
  target: ['es2022'],
  external: ['ethers'],
  define: { 'process.env.NODE_ENV': '"production"', 'global': 'globalThis' },
  entryNames: '[name]-[hash]', chunkNames: 'chunk-[hash]',
  outdir: outDir, metafile: true, legalComments: 'linked', logLevel: 'warning',
});
(await import('node:fs')).writeFileSync(path.join(outDir,'..','appkit-meta.json'), JSON.stringify(r.metafile));
```

The build ran with no warnings. After the build, every one of the 136 files was re-hashed with `openssl dgst -sha384 -binary FILE | openssl base64 -A`. All 136 values match the table below and both origin keys in `waap-importmap-appkit.html` (0 differences).

### Files

Role says which entry the file is (or its largest input), and when it was loaded: "static on WC click" means it is in the static import closure of the three entries; "lazy" means a dynamic import inside AppKit.

| File | Bytes | sha384 | Role |
|---|---|---|---|
| `appkit-adapter-ethers-UHIDQQSO.js` | 749096 | `sha384-QVEug59gnVFwkGk+j4jDNpJ6nSTw3TqALMq9ngfs+t7kQkiLh/F9KUUwW0z7I/Ka` | entry `@reown/appkit-adapter-ethers` (imports `ethers` via the import map); static on WC click |
| `appkit-networks-WY355PSW.js` | 23715 | `sha384-BzQnMb29XAsxUcTLDXjufesPAG+Xhtn/overLXFaZkFbInytXts7ubKU8wsY0PQx` | entry `@reown/appkit/networks`; static on WC click |
| `appkit-UFGJYUJQ.js` | 510 | `sha384-Initxkgxt03ghG4ppTRtXFkiDIo+ZYKTZTaSr55xIfRmBF/Yfoj+P7tx67BgfwdN` | entry `@reown/appkit`; static on WC click |
| `chunk-22L6LKCH.js` | 10846 | `sha384-vnY9jRvGmor07koYb+nNj8eAPsQwlwzbBuh/cnw6SJpH6ZGV4T2Tg+7KzxQYTj95` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/email.js; lazy, not fetched in runs |
| `chunk-2ZFGKRUN.js` | 6799 | `sha384-zlvXrT1yyQiAcB/AzWhbqhoqF1Yg8XLrbF6bslgNpGu1oqhvNBUJv4WFg253s4S3` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/receive.js; lazy, fetched on WC click |
| `chunk-32INXUCO.js` | 4473 | `sha384-atlO0Zy5GnaTVzOOOyUMQFZVmi4/9ora98Wdlrk9yml9penzxNS3x7eFg2VW0VOi` | lazy: @phosphor-icons/webcomponents/dist/icons/PhSpinner.mjs; lazy, not fetched in runs |
| `chunk-3B5OEAIK.js` | 2986 | `sha384-rweZfOB4G2PWtc2A3MK4ZPkIP+1Hxzsk60XIMqjaTXl4HqC63UA3mSYVOTUG9i3x` | lazy: @phosphor-icons/webcomponents/dist/icons/PhVault.mjs; lazy, not fetched in runs |
| `chunk-3CXUD3G6.js` | 0 | `sha384-OLBgp1GsljhM2TJ+sbHjaiH9txEUvgdDTAzHv2P24donTt6/529l+9Ua0vFImLlb` | empty shared chunk (esbuild split point); lazy, fetched on WC click |
| `chunk-3EVZN272.js` | 21226 | `sha384-STN+Xwfxpnyo9SOTnY/EfdwClLWwq6JQFykRlFB8J6UbTN1yG9D1Ub1w8bI1nh1w` | mostly @reown/appkit-scaffold-ui/…; lazy, fetched on WC click |
| `chunk-3ISFOTKS.js` | 3116 | `sha384-ggl2zt39LHKr/a8EyQqwdLpRlvTqRPOPwp3e1cUNYqeIPRsZEk9Ha1Nr+eQ+LGfz` | lazy: @phosphor-icons/webcomponents/dist/icons/PhPaperPlaneRight.mjs; lazy, not fetched in runs |
| `chunk-3NPI37X2.js` | 9944 | `sha384-/QSBR+ggx7Kvt46/geRI7MFXw4ZcYQMG8CuNfMCyzGQDpaaJtA3Qtc2AJxj8S4ry` | lazy: @safe-global/safe-apps-sdk/dist/esm/index.js; lazy, not fetched in runs |
| `chunk-3PYMWW4E.js` | 128864 | `sha384-657YKBwIzW1zgx1WQkWYIHTnNJcfcnC0QKxx4tigIyd9S5lmFcHh2KiYUXG+vSYl` | mostly @noble/curves/esm/abstract/weierstrass.js; lazy, not fetched in runs |
| `chunk-3WHI2FVN.js` | 2519 | `sha384-yKUIyHSZYTsnQeR+qUqy+GwUI+4Bb/Go4O1VpovKRNFNNG+vXWhtn/Pb65GVcI8G` | lazy: @phosphor-icons/webcomponents/dist/icons/PhX.mjs; lazy, fetched on WC click |
| `chunk-46KT2D64.js` | 4242 | `sha384-8Q/lN8oO7skHjfRsMktSuPatSQv+M3R5YTQ1+720TeRDIa6/DYNyuuXh1liB9+9Z` | lazy: @phosphor-icons/webcomponents/dist/icons/PhIdentificationCard.mjs; lazy, not fetched in runs |
| `chunk-4TRYCVZA.js` | 55077 | `sha384-VVNvKjy39OcDJyNYLa4Bcgp7cp6MGMdTStDC06nH4IOattB6bphQUS6RxXvXcgxm` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/swaps.js; lazy, not fetched in runs |
| `chunk-53ZLFY2D.js` | 2797 | `sha384-4kAO95KZ1iJpHr4xOcflyydse2jFtHc+h7+DCx6I1JRqdxZIFh/t4vq3QAeCk8lT` | lazy: @phosphor-icons/webcomponents/dist/icons/PhInfo.mjs; lazy, fetched on WC click |
| `chunk-5I6PU4G7.js` | 237998 | `sha384-rSXRwHBtvIN3wbQM5yhmTFX8tvYIy/GRQ6hZL2pMS7p2FmM/xwQsCx+CDsBdyVAw` | lazy: @coinbase/wallet-sdk/dist/index.js; lazy, not fetched in runs |
| `chunk-5R2JGR7O.js` | 4833 | `sha384-0MWISwDh9PYjLdtVOuR5kxW8CioZVHU1dCJjaHa2EcYyiEzxk+LRd7Ngx2HaC33b` | mostly @reown/appkit-scaffold-ui/…; lazy, fetched on WC click |
| `chunk-5WTFWRCP.js` | 0 | `sha384-OLBgp1GsljhM2TJ+sbHjaiH9txEUvgdDTAzHv2P24donTt6/529l+9Ua0vFImLlb` | empty shared chunk (esbuild split point); lazy, fetched on WC click |
| `chunk-637ILM3D.js` | 4937 | `sha384-PAWbBsidHXemJ5oW4BGSTzUb4uqKoTYD4C27Z3uS9yrzE7a1fx/U0ynByeJ+Ig/I` | lazy: @phosphor-icons/webcomponents/dist/icons/PhLightbulb.mjs; lazy, not fetched in runs |
| `chunk-6IL43U6B.js` | 1905 | `sha384-DHT7DEEB3kNXMtKEJcD3xu9RRuGxvCh3tFQKUMD+2ejCTbIsurl5t1Bdqdi0p29q` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCaretLeft.mjs; lazy, fetched on WC click |
| `chunk-6WO5YTTB.js` | 289113 | `sha384-AVNTfK2qfbe7GbJeUhlBst5OdQj8UV1cRrY0UeIBjY8wVwopAKFa1RSx8Clc3DpT` | mostly viem/_esm/tempo/Abis.js; static on WC click |
| `chunk-76GE7QFF.js` | 253775 | `sha384-AvraLr3mPJxlGxUTy/VxrhKU9L2/MDRnRMAtAc1j9yV/lqMvF1+GKHgtG/7N2nzp` | lazy: @base-org/account/dist/index.js; lazy, not fetched in runs |
| `chunk-7ASIUNE4.js` | 1292 | `sha384-MxI5VcDVGgfp/jBiAz+KLZwqEI85JOJFHuDiJf7XIpcRL4uWFe+434cOsmVGqkBb` | empty shared chunk; lazy, not fetched in runs |
| `chunk-7D4ICSGQ.js` | 1525 | `sha384-w0vkSu7LtPAqysxjkIYFE8j37N3zoMEdRDN3Um2GkP5yY3MUDaj2ZlZt9XjbMaS2` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-7OGPFUAS.js` | 2236 | `sha384-uEQyQDE34IvOMXffzza4TQqtRRyO5MwPyGhvddmX41DDs6MkSa7ZS8XFW7wE6H/N` | lazy: @phosphor-icons/webcomponents/dist/icons/PhMagnifyingGlass.mjs; lazy, fetched on WC click |
| `chunk-7R5TELR7.js` | 46076 | `sha384-wf8LLcYiMAK5ergrJ40iO+gd0Q9e03doO3erTbCr+CszYuYUrtAmNPPyAGJDlwZT` | mostly @reown/appkit-ui/dist/esm/src/assets/visual/system.js; lazy, fetched on WC click |
| `chunk-AXS6KA4F.js` | 2947 | `sha384-eM7G/Vc8pv4LfoBGa4Q/kVZdcB89d6DwspddODIO/56NI5SKDHIqBaNX6azY8sRK` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowSquareOut.mjs; lazy, not fetched in runs |
| `chunk-BECV2NOW.js` | 54205 | `sha384-7uq9+m9CK1s0EoHXTWwPrSMwDE4vygFEzXXD7m87yviChkLyQyLmby+BHzbxWDsy` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-BKQ6CPT2.js` | 98 | `sha384-SdNFr1OVwK14sUDugL0guEAh1rrG9EjiqH/dVqXHJE+Pk+9z7jjgfQd9t9jo23tM` | empty shared chunk; lazy, not fetched in runs |
| `chunk-BW3JBF23.js` | 12125 | `sha384-Jv6wKpJD1NTboD8GPMQekqE0TiK+i1KfGZGOnbDrFEdauqEYQsORE2V+tfF5jlpP` | lazy: @phosphor-icons/webcomponents/dist/icons/PhSealCheck.mjs; lazy, not fetched in runs |
| `chunk-CQK5P44A.js` | 1496 | `sha384-T2WYX5brHrieIW5FTAUoY6dwuvVE2PaVEzf5r2PKy3DDhDzKCaNBmN/00iYPq/9W` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-D4UO3GNG.js` | 4620 | `sha384-T++Sr1jjElVvWwBgYjvgLn9RAs2Yn9Wcied7E9iMtfiMZIfKYlM1rcX4ANLljtOp` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-D5X2ROFP.js` | 13127 | `sha384-F4JIbAqWpieIoEY83pwgw8VgYjnYqZPAfIcvteRR5wMktJmL3WuaYJ3RxtGSbSXq` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/reown-authentication/data-capture.js; lazy, not fetched in runs |
| `chunk-D6ZNP6MU.js` | 16920 | `sha384-FHVrcHW2He0piDwNlNskQ+4sQuC3/1dsSxNayf5CL1QJstSh6pqrFsFyO77jmpbA` | mostly @reown/appkit-scaffold-ui/dist/esm/src/modal/w3m-router/index.js; lazy, fetched on WC click |
| `chunk-DANCIB5O.js` | 70245 | `sha384-ptIeLVXaEs/gjL0L2GtS0dTl2gFXV5pFYDcV6EafpD2Al65/i55adiRtS0ayY6v7` | lazy: viem/_esm/tempo/internal/resolveError.js; lazy, not fetched in runs |
| `chunk-DMQ2CZDV.js` | 2085 | `sha384-v/FnZfvrnxnQwH+eSKE9wL51vWSytqvqOKR4tU7ksvDUOK21WOQxZ+YKYwZfRZ1d` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowUpRight.mjs; lazy, not fetched in runs |
| `chunk-DQFFANOV.js` | 3267 | `sha384-epaUOU/Hrdx9YkppAhtNcvpgXWe56smSr1sZSTgY+NntyPjZHSt6YwLEq/GPHWh3` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-DTCX6FCV.js` | 5744 | `sha384-+HUAEqLBUcZuTUePV+rrA1vhZOXl7TYlNbefmAYbA+w8at8C35xBTEe37ZZ1aXAd` | lazy: @phosphor-icons/webcomponents/dist/icons/PhGlobe.mjs; lazy, not fetched in runs |
| `chunk-DWYPSUJB.js` | 3048 | `sha384-LFJ4OvvckXrBk227Vc48cCX7R4SMNsiQlrjIsxGLS9fYuOGiEeg2wYYmGdB+ijys` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-EAN3JHF6.js` | 7551 | `sha384-GV9PdlRIYkfyHSFu+eSorlU+NZdlAJLxxmHB4F7vh/0wFc5iKK959kxsZQWkcFEa` | mostly viem/node_modules/@noble/curves/esm/abstract/utils.js; static on WC click |
| `chunk-ECDJMEK5.js` | 2118 | `sha384-m96Fu9ZX7i2819uNH7nxKKeSZiGlDrSqYISdBeH7V6vSuxjJEWL6evatlCEtfVFq` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowDown.mjs; lazy, not fetched in runs |
| `chunk-EED7ILG4.js` | 586561 | `sha384-0olzJINu/DuZkd4W+wVSRaOoVn29JYzVRHRcI/m3wCfvRCHGYW0guxG8vBeaYg1d` | mostly @walletconnect/utils/dist/index.js; static on WC click |
| `chunk-ENMOQYSE.js` | 1397 | `sha384-O6h5gRiyHpufAfZ9XraucrxwxSdBt1JQKrc7fZK4k7L8oJZ3keDPA0c5O/fuFNrl` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/transactions.js; lazy, not fetched in runs |
| `chunk-ER7JO7BL.js` | 77102 | `sha384-0B/IANwNbh5hGFVTzOfd+hWBKSB/MASoenSz77oq+6gGGPH72b2Q4NSFxbts5O3o` | mostly @reown/appkit-pay/…; lazy, fetched on WC click |
| `chunk-ETVDJGEL.js` | 29995 | `sha384-YNEPOtaERNYEqxxZYdfDbljpsZvESBnbkokdwbjveXM+mcmuQY9oG7OW1F9X8IiH` | mostly qrcode/lib/core/qrcode.js; lazy, fetched on WC click |
| `chunk-EXAIWQBP.js` | 3653 | `sha384-npbvZJ/JlD8ErN1dHVYfKZ+fBQBi7B4CPfmP3kLVMnC7JWOgq+3ipbtRQw4bOI7g` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-FAQKHNHR.js` | 9641 | `sha384-Vg5xOQMWGHN38gW6fgVYjdc0IJ9Hzv7XUzFJjbvV/y5mAzRimJfGUXhoRNrhTcBh` | mostly @reown/appkit-scaffold-ui/…; lazy, not fetched in runs |
| `chunk-FBAUZEKU.js` | 2740 | `sha384-p8jJfTq/gvpasb0b0xyrQuOQWk2YPJ8nwXVAY+9PDv1qXbCaimrX8zOeRARnsLJR` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCircleHalf.mjs; lazy, not fetched in runs |
| `chunk-FGI552L3.js` | 3241 | `sha384-+r87sd1iboEYFjpys5BWV9RuNRKOw2BC17crGSBSMuRTo/z3mcoDZIRvWJq8cZKt` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-FKZBMTM7.js` | 5781 | `sha384-Cpzdp8KGggxEpq1rChgPgXTbfSJicgpqOlwC89YuU2Dj1lUOiqfKQQ+3HkX4rnvm` | mostly @reown/appkit-controllers/…; lazy, not fetched in runs |
| `chunk-FP6LJL4J.js` | 2133 | `sha384-pgaN/0bFwx6iDG+ojDXRpRHPsyxeBweIY+ojBhpBFJyXQ6PWk8GBXT+keMPUSnLe` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowRight.mjs; lazy, not fetched in runs |
| `chunk-FPKMEASC.js` | 7540 | `sha384-ArFCmr8KE9N4vNKqnVgs6O+TDEljP911QAIJEiUpxPWaOeLD2rTbl3squgEevTWL` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-GECKKE5G.js` | 0 | `sha384-OLBgp1GsljhM2TJ+sbHjaiH9txEUvgdDTAzHv2P24donTt6/529l+9Ua0vFImLlb` | empty shared chunk (esbuild split point); lazy, fetched on WC click |
| `chunk-GQBCRXFF.js` | 18314 | `sha384-QpVfTwGDOxcWA/vn4qqiiYNbibe9UuICLeYFkeo5ZVvpgaNWlj6zHkynIfUfFgs7` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/socials.js; lazy, not fetched in runs |
| `chunk-GQH4QDTK.js` | 2961 | `sha384-yjZ+EVyr+fOysRTCltE17I1dIQRp9lyohEJOzWAM7rQA+c4kKMjujSFD3wtpZM9X` | lazy: @phosphor-icons/webcomponents/dist/icons/PhBank.mjs; lazy, not fetched in runs |
| `chunk-GT5Z2XXQ.js` | 2452 | `sha384-wR0XdG4JaHrCZeLLdQAn16yDQnt+9NsVvh6e7LChYLphrA0qowjHr+0D5dJbtMq6` | lazy: @phosphor-icons/webcomponents/dist/icons/PhWarningCircle.mjs; lazy, not fetched in runs |
| `chunk-HCCRRFS2.js` | 2129 | `sha384-KoMHwvTChfQBtDXyQVKbPMy9HM8zHDy+LcxPR5FdZTkh42PZw5jISfaLW2tjuYGl` | lazy: @phosphor-icons/webcomponents/dist/icons/PhPlus.mjs; lazy, not fetched in runs |
| `chunk-HHOHKD4J.js` | 2706 | `sha384-zskBuykn5JG5twBlStxOc49SXcaWArk3G2eEPv0Lwt0ur1PsKZRFqoLP43Vmk3WO` | lazy: @phosphor-icons/webcomponents/dist/icons/PhUser.mjs; lazy, not fetched in runs |
| `chunk-HLOL4OK4.js` | 2045 | `sha384-sKh9rWta4DK19/QLg//86w5BkcVbpJMdarR6oAp5z4gexxettktjjLGs92ZtI1yd` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCaretUp.mjs; lazy, not fetched in runs |
| `chunk-HRDUULTU.js` | 2594 | `sha384-/7X+5c9SXED/k3y5ktENpxSDexcYXIWUhQfxJJVGUNL0feFrZ3rJSmDTzdytdNeJ` | lazy: @phosphor-icons/webcomponents/dist/icons/PhDeviceMobile.mjs; lazy, not fetched in runs |
| `chunk-HYZURHER.js` | 16764 | `sha384-xZhekNNi+nGFc6b93z7fijw5oQUQrjDr3jbRbmfqwHGAEv/YhNTApNt/4LSefy0J` | mostly @safe-global/safe-gateway-typescript-sdk/dist/index.js; static on WC click |
| `chunk-IBBXSV73.js` | 38653 | `sha384-HSnGK2wtRZe2SVbhGLUN4flR1DrfRujjdMv6uad6+KRtmoSIkRb3zXWDRoQ7KGnn` | mostly viem/node_modules/@noble/curves/esm/abstract/weierstrass.js; static on WC click |
| `chunk-IEPUJJV6.js` | 1981 | `sha384-O9BN6gHOQ5slARg1q03cH9UK1rQqhTTxz8iWjzfjqG4F3Zw3URe8EPmTzYByoJ19` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCaretRight.mjs; lazy, fetched on WC click |
| `chunk-IQIZPQPT.js` | 3889 | `sha384-bewO5MnCpztNu1+WpdkM4A/VZEH1nxFmw1KJ/6YdePEj7LSUPF9MRBoJ1bonro48` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowsClockwise.mjs; lazy, not fetched in runs |
| `chunk-IV5FR2YO.js` | 942 | `sha384-sETg1ELYDDW1ZEyy0mcKGqx/h958QvBs8/it2gkUQnPq8l/bnJfqAiay1jYDUgIV` | mostly idb-keyval/dist/index.js; static on WC click |
| `chunk-IWINWK6D.js` | 17108 | `sha384-ACHTJstxdyWKdmExFTGUI9p+Z2ZQoEbKDIf+NqDbLRGBArrPVsmcoATLq12WCv6c` | mostly @phosphor-icons/webcomponents/…; lazy, fetched on WC click |
| `chunk-J2XG3ZML.js` | 14236 | `sha384-vMiDeQ8tNuFxdGa3ObCArvzqYCAXkNuJ8pQgTEcFaJsrafhXmp0eUSXrGF3bT2tn` | empty shared chunk; lazy, not fetched in runs |
| `chunk-J4TXWYGR.js` | 23627 | `sha384-s4DG57HLlKT5TnD4jmSV/CA2l5kRfVU8R+eJO5ag8qv2OdnEj1bNTrFAx//E94nE` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/embedded-wallet.js; lazy, not fetched in runs |
| `chunk-JEWQBEMQ.js` | 0 | `sha384-OLBgp1GsljhM2TJ+sbHjaiH9txEUvgdDTAzHv2P24donTt6/529l+9Ua0vFImLlb` | empty shared chunk (esbuild split point); lazy, fetched on WC click |
| `chunk-JPYB4GKM.js` | 220554 | `sha384-1lELGnKxnnFG1TSU9LsRtyb108b0/lCKB9Kcc6bfVZ/yF3EGXaiMy1onxuFVwbWr` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/index.js; lazy, fetched on WC click |
| `chunk-JV2F7NOC.js` | 2384 | `sha384-Vnk4stwtVcgzT3UdUHagRCwNA0clIwCgas6KlOm5J9A3iCg7MC3snkb1GLRWaFNN` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCopy.mjs; lazy, fetched on WC click |
| `chunk-KL2DZ7E2.js` | 833 | `sha384-1kwJqI/9FKZ5j2o9zacn3wehBiSVRxjuRJFQjt0/O2kzRe3ctbDWxvnK8NVG5N/M` | empty shared chunk; static on WC click |
| `chunk-KNO6SFEK.js` | 2787 | `sha384-1KJGxZDWHjD8Wa/5sg/LIL4tEA3S9/V3ny7odOl1O2peU/0v0qi0SmsDefDP1BRm` | lazy: @phosphor-icons/webcomponents/dist/icons/PhSignOut.mjs; lazy, not fetched in runs |
| `chunk-KWD2ZOZU.js` | 2141 | `sha384-FS4SL+tF+WV1bpp0PdyG9fsEVaKSz9FPa99oK9JwNmzaSdZUkMcc+0CBOynU5vkp` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowLeft.mjs; lazy, not fetched in runs |
| `chunk-L3IXLXUD.js` | 219 | `sha384-f2rDJC6okEN32d3EnsCroJmf89x2B0+urbrzL1lhYjDcR2QmVBb/aTSequgRKr1K` | empty shared chunk; lazy, not fetched in runs |
| `chunk-LG6Q4N77.js` | 3268 | `sha384-GSnZz2/Yp336lUJem6UpazS7BYIL+HPWRhxom9EPmSQwDZSnD8ijJ6ya2d9Yiw6a` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCurrencyDollar.mjs; lazy, not fetched in runs |
| `chunk-LSICG5IW.js` | 1564 | `sha384-woKXJ3WNTojU5vuLyeCLnSd8iXYCG8hxq8vDuEDSEnc7W94IpC7ERbzeASOCGCXl` | mostly @reown/appkit-controllers/dist/esm/src/utils/SocialsUtil.js; lazy, fetched on WC click |
| `chunk-LV554I64.js` | 3456 | `sha384-cMubE5CVc0Qg0mQ9o3Yu7Ca6Apn+APp+kWW48Egq8Hw9bkBvbTeu/XSD7FMgIOzd` | lazy: @phosphor-icons/webcomponents/dist/icons/PhImage.mjs; lazy, not fetched in runs |
| `chunk-M7NA57QX.js` | 2394 | `sha384-j//7hgZH0Pmc4n0uke++e6d2pn1TCcIeS90Vi1vKqq4Bck26+BJSz0+ShvwLTbnO` | lazy: @phosphor-icons/webcomponents/dist/icons/PhClock.mjs; lazy, not fetched in runs |
| `chunk-MATGELOR.js` | 3928 | `sha384-lWvEqJlDK0sXWuy3g0UKi+WxJJJeY3gU/MgFo5o3XY9bzfcx2lRVoORz/Lp5YS0P` | lazy: @phosphor-icons/webcomponents/dist/icons/PhWarning.mjs; lazy, not fetched in runs |
| `chunk-MSW6QP6X.js` | 2865 | `sha384-vbdhwJh/y9TrdlcfSTNaO0tx/6DQe2VxNsXyOcX6owdj4HqIcVJuWoZ3hmbL5cI6` | lazy: @phosphor-icons/webcomponents/dist/icons/PhQuestionMark.mjs; lazy, not fetched in runs |
| `chunk-NBRSFSV2.js` | 2608 | `sha384-ZFW3ISO5FoUcQuW2w76AOpTMLXoHB6qyMZ3pzlcOFUE0kPT83zmy7FYgAHHY0llg` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowClockwise.mjs; lazy, not fetched in runs |
| `chunk-NDKIAZ6P.js` | 2436 | `sha384-pLd/KvDCSgfX9tVVlC1dZjKm+opLFVECDlhWFbLbhYl7kCB71ScbTWinrrndvNnm` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-NFPACN6Y.js` | 15052 | `sha384-qPtgwYDdL8tYhwHmxFqBVwh/E9CahXikFadVWWwBVESvMk4PsDLO4/T2G73r8uKQ` | mostly @reown/appkit-utils/dist/esm/src/PresetsUtil.js; static on WC click |
| `chunk-OAPRKNNQ.js` | 5600 | `sha384-YKFRCnRFKXnXIkp8a4bsdOgbtZjPZCwcth61knPTZiw8xTJfftG4S8ks+ET3l4iT` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-OFUZG2XS.js` | 3377 | `sha384-6OdpQtQZIhQbb4yoMJgs9oy11iEH+I5z/9wKbtZBJnAR/2UFsoRJvfFtJMxHApm1` | lazy: viem/node_modules/ox/_esm/tempo/internal/mine.wasm.js; lazy, not fetched in runs |
| `chunk-OH4GLXJP.js` | 2800 | `sha384-7oTT5MB0HhvepsDrEm6psPQI+w3k9IHip+LoSkALAlzC4S0X8nGUfAfiT8Or2/6s` | lazy: @phosphor-icons/webcomponents/dist/icons/PhPower.mjs; lazy, not fetched in runs |
| `chunk-OLXTHUWK.js` | 1274 | `sha384-ZxOPxKXqsd5jQ9bun7KHg6sX6l56RqOGijPwXGVqTxmX30ERu0gz76KhXrgq99Z4` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-OOXP7B3Y.js` | 33663 | `sha384-mT091Bm5iw7YVyYPQavLIXhcJiOLXfOWRnvW3eQxpvubpTGpGFlbFhhfV8jizhuE` | mostly dayjs/dayjs.min.js; static on WC click |
| `chunk-OSCAN2MZ.js` | 1965 | `sha384-mgcPdXA8TwrYiBq7JytqGSw2DubnhLAf//Xo6MmiTFRVpBvtDXUuFCi/vLWdtP9T` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCaretDown.mjs; lazy, not fetched in runs |
| `chunk-OZS6W5T7.js` | 2807 | `sha384-EwKzv5xDw5kqEgQTX9ZrqL77CaY7/HK4bY+PeAtDPkbBs0q5ss0GfhePcjYdyXe6` | lazy: @phosphor-icons/webcomponents/dist/icons/PhDesktop.mjs; lazy, not fetched in runs |
| `chunk-P7HL3J7W.js` | 47556 | `sha384-eHzRfXY3QDmk8XWswloADR+nI2ZGvNV54p27KYvyOpt6lgPae9yaTJhH21BsWIpm` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/w3m-modal.js; lazy, fetched on WC click |
| `chunk-PEUITO24.js` | 6234 | `sha384-Qoo4p5CYHmhID9CTFGAv/Ebwus3hho9wWijkCwU2rK8bgp5FuxwFb/NxFkHfOSDR` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-PF24NIDI.js` | 223 | `sha384-wr6DaiqzNbsSfcZ7m2cAaEj9OO6NVARMz5b+Et/O/qXqvGJ/bcejPUCW1pstltpo` | empty shared chunk; lazy, not fetched in runs |
| `chunk-PHISTC4S.js` | 8007 | `sha384-VPNGRFS4Dmu11g9mOJQYIXWv9CzC/Vm/x86JGLiyOx4AwCB2crezj7WdX3pbrZt4` | mostly viem/node_modules/ox/_esm/erc6492/SignatureErc6492.js; static on WC click |
| `chunk-PWMER4YI.js` | 385 | `sha384-3TaLyxdbhTwbVJAQInViAdYy3UmUp3Bd5e7XDin6ZTUtk/KM3XoZcvsGoVVml7j6` | empty shared chunk; lazy, not fetched in runs |
| `chunk-PYCKLDH4.js` | 2834 | `sha384-b4JukAobFwGIa00R27IEGzCt09u620SE6Ni3yCFYJjeIM/gSRTvUlKF7XCYoDrey` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowCircleDown.mjs; lazy, not fetched in runs |
| `chunk-PZ6SOMJN.js` | 2131 | `sha384-oNGTmhmJMPSthPEvj9UzQPLVScVTvgRFFLt4C7Xl/c+jEP7APclwPsm+n9uKPwEj` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCheck.mjs; lazy, not fetched in runs |
| `chunk-Q6JJIGR6.js` | 2955 | `sha384-+nhh/JvrvXuu90YQp8gxTUrBLjhEeeTCuMB8V4HgIQtET6YKeTUucobOrjqoe6HO` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCreditCard.mjs; lazy, not fetched in runs |
| `chunk-QDFECVHY.js` | 2961 | `sha384-iQZKRUykQnFYES7p/re/IK+h6jpStuGQUkRPaWyZwbLH7VwTsswiUO11W5r4W2yl` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-QH2PTFA3.js` | 5107 | `sha384-Qlcwi8sTRb3+NiYr828VHiJyXqC7PfgVZcw/Rptxyi2J5A1p+n+NN7iZJ07O8HKK` | mostly @reown/appkit-scaffold-ui/…; lazy, fetched on WC click |
| `chunk-QJ2OYDWZ.js` | 313197 | `sha384-TBnvUA6uad8KcTRwSGCVQjOAYzikU2AodbItPUv3blEHUuW3R5+/I4yvx88Nd/48` | mostly viem/_esm/chains/index.js; static on WC click |
| `chunk-QNSCQRJK.js` | 1951 | `sha384-q9Ac+Hr+DFOZy64UtFNY13Shf4ozwvAoU4/VQUknsqfKItzztUU7QVQq0Gs+eS+R` | mostly lit-html/async-directive.js; lazy, fetched on WC click |
| `chunk-QSKOCRCK.js` | 2950 | `sha384-6KCJNxmxVdodHc2nVvztOW7BMzh4tIlGTobgopIEimx7m4btI8zBM4ELz2xAQEP/` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowsDownUp.mjs; lazy, not fetched in runs |
| `chunk-QUK436M2.js` | 2531 | `sha384-DiNf7L218qWrofuY53zPrCwUXVI1mWJZIxjjH2Wx/vUcE8CoLMO1QDxRcneSnl3X` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-QY2O5GEE.js` | 2827 | `sha384-A6p69nISCCeFtmZ5JveahHezd6K6ARfK4tdIAXBpIad9ZhNvrpAgxWKITT5A7d4p` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowsLeftRight.mjs; lazy, not fetched in runs |
| `chunk-R7KBODVF.js` | 2386 | `sha384-TEefgwpOANCwEq/6EujqYBdDmlDl0BC9mwKGxKbs0kDzZ/AL6O155cFCp8ItHbkY` | lazy: @phosphor-icons/webcomponents/dist/icons/PhFunnelSimple.mjs; lazy, not fetched in runs |
| `chunk-RI24VZ65.js` | 0 | `sha384-OLBgp1GsljhM2TJ+sbHjaiH9txEUvgdDTAzHv2P24donTt6/529l+9Ua0vFImLlb` | empty shared chunk (esbuild split point); lazy, fetched on WC click |
| `chunk-RLHDCJHV.js` | 16072 | `sha384-VRh+HW2u7/2XF/7LIMgPt2Fl/JNBsPIOqLwKEPWLmb04YTTSM8TQhg/FiF2xm2fn` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/pay-with-exchange.js; lazy, not fetched in runs |
| `chunk-S2MUGOAH.js` | 2709 | `sha384-26pZRCO8O7Y0tOIjsgPSWqy1OUo0zHlxY7l0Stmc3a/An3FeybfEia2Vn4bIxmj3` | lazy: @phosphor-icons/webcomponents/dist/icons/PhEnvelope.mjs; lazy, not fetched in runs |
| `chunk-SDISXDTK.js` | 4796 | `sha384-4LqRPK3dZqXb08C+E1FftfhaYyI/ceZ9q33jy4qCOs0pnjfByNHly3JZM3xt0mJP` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-SDIUYRN4.js` | 23928 | `sha384-EjMmaS/Ynw+s5sulOsq44pf9rQcS1XFa9QKRxVhoGgeaNmpG0llwk/zd0nglSxRy` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/onramp.js; lazy, not fetched in runs |
| `chunk-STUYMWDA.js` | 2851 | `sha384-Rrxovdcap+gYOL0xZT+J11UhkA9Troy+znIb9e5zdd9zz/2jmLRfTZEUgjYTNt2r` | lazy: @phosphor-icons/webcomponents/dist/icons/PhWallet.mjs; lazy, fetched on WC click |
| `chunk-T73MTQPZ.js` | 4056 | `sha384-3enCTJx7wr3/Z2FN5+CwSyvOkuRNEZrxePAf7xNesscjNAL/ZGSSM5f3ym1aU0Pw` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-TDG4ST62.js` | 33646 | `sha384-QGIZH5fTxUqJt7spClOc63BS1gy5BR6Qyldlfc33rxryDV5v57KilJoyfCBcvkFE` | lazy: @reown/appkit-scaffold-ui/dist/esm/exports/send.js; lazy, fetched on WC click |
| `chunk-TY7K2MPP.js` | 2273 | `sha384-GAUCk6bmbvLAxxLjq5R41JNC3vndfYWjYVlfl7On6OdmseBS6Wsp3B+kFa5aNpFF` | lazy: @phosphor-icons/webcomponents/dist/icons/PhDotsThree.mjs; lazy, not fetched in runs |
| `chunk-UNR4N42Y.js` | 5397 | `sha384-sKFEMdAPAmTAGlUlWjTVTqqNYSPPDJuv+FiW7KCEk2QrS6YRk78Zlft63SPcPRIt` | lazy: @phosphor-icons/webcomponents/dist/icons/PhPuzzlePiece.mjs; lazy, not fetched in runs |
| `chunk-UZZHGUGU.js` | 3005 | `sha384-lFX7fhkjSEPrQ28q4nFDmj7OlbN4Zv62zPW28ZbJjXkFTcH5kgCf//eCTga1AEH/` | lazy: @phosphor-icons/webcomponents/dist/icons/PhCompass.mjs; lazy, not fetched in runs |
| `chunk-VG3SCGB4.js` | 3336 | `sha384-E9XU6YoQuEhLwWficmMyQg//W7lGkbtffM3FSw0sjspPwYa7StNPDZVsuvwGz5vL` | lazy: @phosphor-icons/webcomponents/dist/icons/PhQuestion.mjs; lazy, fetched on WC click |
| `chunk-VMRG3PCJ.js` | 59404 | `sha384-Xsbk+2CF2K3HRvWBK3m0sQy3d1bDodNbEDDv4HjV2s9DoB/gNDFn0U1IjYZaB6tc` | mostly @reown/appkit/…; static on WC click |
| `chunk-VR4N6VMW.js` | 4946 | `sha384-0xMF5Ja09TRLnivhfsOhEjukUI5CDYYfYBE0K+rdYus51WjgEEScLoG/zDtgTDBM` | lazy: @phosphor-icons/webcomponents/dist/icons/PhQrCode.mjs; lazy, not fetched in runs |
| `chunk-VUHM5F3H.js` | 10076 | `sha384-oxHNZJRVpmk+g/MV665zk7L5a/0jN4FRENOIIxZgvrEVQ0B3XJF7x2nNdHnUlvLg` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-WBRIZLKB.js` | 2908 | `sha384-dq0CD8RiuOobB59+/LlJHR5rdwbiFaNjxPzTyj5viphgL7CnrEy9VzgdCfZ8ZJ3P` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-WPUFKQIO.js` | 147102 | `sha384-OQ+e8yvTXyhjmM1lu4SbRIjUxK7NINbhLao5wlSmWs4nzmFjY2WaK30ucGyOLjji` | mostly viem/_esm/constants/abis.js; static on WC click |
| `chunk-XLE3FPUX.js` | 443 | `sha384-11nNw8ZmrmDGcsLb1V6J5JfXsR61U2UUiRhvuYNSSNCpZXpvwVkudrBWmtkNAD53` | mostly isows/_esm/utils.js; static on WC click |
| `chunk-XWGBID2E.js` | 111769 | `sha384-khy5jXTTdF+tPtiezhUn72WCyN/aEJu6q9DfrrYvV05ifyJ35WFj2of/rRdy2MRX` | mostly viem/node_modules/ox/_esm/core/internal/abiParameters.js; static on WC click |
| `chunk-XWICFLK5.js` | 5756 | `sha384-kgWE4vV6tucWFskjaI1qpEsJUaWJWPt2NAzvrJ6h30zIDNt2YrTJVjCZ1f4St45Y` | mostly viem/_esm/actions/public/multicall.js; static on WC click |
| `chunk-XXQYS3DE.js` | 487 | `sha384-gyT/VbhFgVXrcVzLlww4vHjsiDbf56+eROFhUGNihEiFb4y0VW4e9goInlm+n7t2` | mostly @reown/appkit-scaffold-ui/dist/esm/src/utils/ConstantsUtil.js; lazy, fetched on WC click |
| `chunk-YKK3SRPE.js` | 218102 | `sha384-1SW3NWqWxvE8dtxdsUqGn/mSLobJYLCuZMDQIxZIem80lm8mzegB4gGLPe3WH8YO` | mostly @reown/appkit-wallet/node_modules/zod/lib/index.mjs; static on WC click |
| `chunk-YPQAU52A.js` | 2193 | `sha384-0+PpKEBMkS5xUOXdtH2MZWwdIyWDDWbyfJhiQj85M48+mBFIR5nE9HHdzQaQL+9W` | lazy: @phosphor-icons/webcomponents/dist/icons/PhArrowUp.mjs; lazy, not fetched in runs |
| `chunk-YYFSVV75.js` | 66516 | `sha384-xelW/Z4VDM9mL9rA3A2nR4x6/9vCC9ydl7HM1sgpvwUFtRP8OP28Grbi89xcKY0U` | mostly viem/_esm/actions/public/simulateCalls.js; static on WC click |
| `chunk-Z5WRNGC4.js` | 3138 | `sha384-ZHjVe1kvt4PH3c5XW6v4XKLWV2dceOO9wN2fOEc9rALgbLZ+CVL67TA8LCYlC/Gw` | lazy: @phosphor-icons/webcomponents/dist/icons/PhTrash.mjs; lazy, not fetched in runs |
| `chunk-ZD6TXFBK.js` | 2768 | `sha384-Pbw5mKpcFKpMCEzr9KMIeSJlAMbUqcyDTAy15YZ9s7lpOwM6wPgxr531RVyAb5wy` | mostly @reown/appkit-ui/…; lazy, fetched on WC click |
| `chunk-ZJBGH56N.js` | 2236 | `sha384-uHw62B+ENmPKm/V5/SYTl02P60oHpvKZspSNHLgvBvG1pRbh9xqBrbF480vKazZM` | lazy: @phosphor-icons/webcomponents/dist/icons/PhBrowser.mjs; lazy, not fetched in runs |
| `chunk-ZM5O5AWK.js` | 0 | `sha384-OLBgp1GsljhM2TJ+sbHjaiH9txEUvgdDTAzHv2P24donTt6/529l+9Ua0vFImLlb` | empty shared chunk (esbuild split point); lazy, fetched on WC click |

## Pages

- `spike/waap-importmap-appkit.html`: `waap-importmap.html` plus (1) three `imports` entries, `@reown/appkit` → `./appkit/appkit-UFGJYUJQ.js`, `@reown/appkit/networks` → `./appkit/appkit-networks-WY355PSW.js`, `@reown/appkit-adapter-ethers` → `./appkit/appkit-adapter-ethers-UHIDQQSO.js`; (2) 272 `integrity` entries, one per bundle file for each of `http://127.0.0.1:8765/appkit/<file>` and `http://localhost:8765/appkit/<file>`; (3) `?inject=1`, which installs a throwaway EIP-1193 test wallet (random key from `ethers.Wallet.createRandom()` at page load, never logged or stored) and announces it over EIP-6963; (4) `window.__spike.siweSign(via)`, which signs a SIWE-style message with `personal_sign` and checks it with `ethers.verifyMessage`. The Reown ID is still read only from `?wc=`. The six original jsDelivr integrity lines were diffed against `waap-importmap.html` and are unchanged.
- `spike/waap-importmap-appkit-badsri.html`: one integrity value changed, the `http://127.0.0.1:8765/appkit/appkit-UFGJYUJQ.js` key (given `appkit-networks`' hash).
- `spike/waap-importmap-appkit-badsri-chunk.html`: one integrity value changed, the `http://localhost:8765/appkit/chunk-EED7ILG4.js` key. This is a transitive static chunk (586 KB, WalletConnect core/utils), and it proves the keys for chunk imports match on the localhost origin too.
- `spike/waap-importmap-appkit-stub.html` + `spike/appkit-stub/walletconnect-unavailable.js`: option 2.

In production the keys would be the Drupal site's absolute URLs (for example `https://site/libraries/…/chunk-X.js`). Each key must equal the URL the browser resolves, as 19-02 run (d) already showed.

## Runs

All runs: HeadlessChrome 154.0.0.0 (`Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/154.0.0.0 Safari/537.36`), agent-browser session `appkit-spike`, `spike/` served by `python3 -m http.server 8765 --bind 127.0.0.1`. Evidence was captured over CDP (`Log.entryAdded`, `Runtime.consoleAPICalled`, `Network.*`, cache disabled) by a monitor that navigated the page itself, while clicks were made with agent-browser. Every output line had the Reown ID replaced with `<WC_ID>` before it was written anywhere. `Runtime.enable` replays the previous page's console lines, so each console excerpt below is trimmed to the page under test.

### (a) Modal with wallet options

- **Page:** `http://127.0.0.1:8765/waap-importmap-appkit.html?wc=<WC_ID>`
- **Result: PASS.** The graph loaded, Sign in opened the WaaP modal with Email, Google, passkey and a **Wallets** section showing **Browser Wallet** and **WalletConnect**. No `/appkit/` file was requested on page load or on opening the modal. There were no SRI or module-resolution errors.
- **Console:**
  ```
  [log] [spike] module graph loaded; initWaaP is function
  [log] [spike] authenticationMethods=["email","social","wallet"] walletConnectProjectId=present
  [log] [spike] initWaaP returned provider
  ```
- **Screenshot:** `spike/screenshots/appkit-run-a-modal.png`

### (b) WalletConnect click

- **Pages:** `http://127.0.0.1:8765/waap-importmap-appkit.html?wc=<WC_ID>` and `http://localhost:8765/waap-importmap-appkit.html?wc=<WC_ID>`
- **Result: PASS on both origins.** Clicking WalletConnect in the WaaP modal loaded the bundle (70 files from `/appkit/`, all integrity-checked) and opened AppKit's `<w3m-modal>` in the top document on the "Connect Wallet" view (WalletConnect QR CODE, Coinbase, My Wallet, Trust Wallet, MetaMask, Binance Wallet, Search Wallet 550+). Clicking "WalletConnect QR CODE" showed the QR code and a "Copy link" button. The `<wui-qr-code>` element held a pairing URI starting `wc:813968276e689a63b37…@2?relay-protocol=irn` (127.0.0.1 run). `login()` then waited for a wallet to scan; with nobody scanning, it rejected after 60 s with `Wallet connection timed out` (WaaP's own `listenToAccountChangeEvent` timeout), which is expected.
- **Browser log:** only the favicon 404 and Chrome's "preloaded using link preload but not used" warnings for `https://fonts.reown.com/KHTeka-Medium.woff2`. **No exceptions, no failed loads, no SRI errors, no 4xx/5xx from any Reown host.**
- **Reown / WalletConnect requests (127.0.0.1 run, de-duplicated; IDs shortened):**
  ```
  Fetch GET  https://api.web3modal.org/appkit/v1/config?projectId=<WC_ID>&st=appkit&sv=html-ethers-1.8.22          200
  Fetch GET  https://api.web3modal.org/appkit/v1/project-limits?projectId=<WC_ID>&st=appkit&sv=html-ethers-1.8.22  200
  Fetch GET  https://api.web3modal.org/getAnalyticsConfig?projectId=<WC_ID>&…                                     200
  Fetch GET  https://api.web3modal.org/getWallets?projectId=<WC_ID>&…&entries=4&chains=eip155%3A1%2C…            200
  Fetch GET  https://api.web3modal.org/getWallets?projectId=<WC_ID>&…&entries=20&badge=certified&names=Browser+Wallet%2CBase+Account%2CCoinbase…  200
  Fetch GET  https://api.web3modal.org/getWalletImage/<id>?projectId=<WC_ID>&…   (4x)                              200
  Fetch GET  https://api.web3modal.org/public/getAssetImage/<id>?projectId=<WC_ID>&…   (14x)                       200
  Ping  POST https://pulse.walletconnect.org/batch?projectId=<WC_ID>&st=appkit&sv=html-ethers-1.8.22   (2x)       202
  Document GET https://verify.walletconnect.org/v3/attestation?projectId=<WC_ID>&origin=http://127.0.0.1:8765&id=…   200
  Font  GET  https://fonts.reown.com/KHTeka-{Light,Regular,Medium}.woff2|.woff, KHTekaMono-Regular.woff2|.woff  200
  WebSocket  wss://relay.walletconnect.org/?auth=<jwt>&projectId=<WC_ID>&ua=wc-2%2Fjs-2.23.7%2Fmacos-chrome-154.0.0%2Fbrowser%3A127.0.0.1%3A8765&useOnCloseEvent=true   handshake 101
  ```
  Requests per origin (127.0.0.1 run): `127.0.0.1:8765` 71 (the page plus the 70 bundle files), `cdn.jsdelivr.net` 6, `staging.waap.xyz` 2, `fonts.reown.com` 7, `api.web3modal.org` 23, `pulse.walletconnect.org` 2, `verify.walletconnect.org` 1. The localhost run was identical apart from the origin (`browser%3Alocalhost%3A8765`, `origin=http://localhost:8765`), with the same 70 files and 0 non-2xx responses.
- **Allowlist:** not triggered on either origin (see Tom gates).
- **Screenshots:** `spike/screenshots/appkit-run-b-walletconnect.png` (Connect Wallet view), `spike/screenshots/appkit-run-b-qr.png` (QR, 127.0.0.1), `spike/screenshots/appkit-run-b-localhost-qr.png` (QR, localhost)

### (c) Browser Wallet with an injected wallet

- **Page:** `http://127.0.0.1:8765/waap-importmap-appkit.html?inject=1&wc=<WC_ID>`
- **Test wallet:** `window.ethereum` backed by `ethers.Wallet.createRandom()` (address `0x56211390815dA9668F3d532731f2B21fACDB16AF` this run; key discarded with the page). It answers `eth_requestAccounts`, `eth_accounts`, `eth_chainId` (`0x1`), `net_version`, `wallet_switchEthereumChain` and `personal_sign`, rejects anything else with code 4200, and announces itself with `eip6963:announceProvider`. The SDK doesn't use EIP-6963 here: `login()` reads `n || window.ethereum` (`evm-dDrPUbNZ.mjs`), so `window.ethereum` is what matters.
- **Result: PASS.** Browser Wallet → `login()` resolved `injected`. No `/appkit/` file was requested on this path. The wallet saw `eth_requestAccounts`, `eth_accounts`, `personal_sign`.
- **Signature:**
  ```
  [log] [spike] login() resolved: injected
  [log] [spike] siweSign {"via":"window.waap","account":"0x56211390815dA9668F3d532731f2B21fACDB16AF","sigPrefix":"0x9a7eb4f423","recovered":"0x56211390815dA9668F3d532731f2B21fACDB16AF","match":true}
  ```
- **Finding for 19-09:** after an `injected` (or `walletconnect`) login, sign through **`window.waap`**, not the object `initWaaP()` returned. The SDK's `setupInjectedWallet` replaces `window.waap` (and `window.silk`) with a wrapper around the external wallet's `request`. The original `initWaaP()` object still routes to the WaaP iframe, and calling `eth_accounts` on it rejected with `The requested account and/or method has not been authorized by the user.`
- **Screenshot:** `spike/screenshots/appkit-run-c-injected-signed.png`

### (d) SRI negative control: one appkit hash wrong

- **Page:** `http://127.0.0.1:8765/waap-importmap-appkit-badsri.html?wc=<WC_ID>` (only the `http://127.0.0.1:8765/appkit/appkit-UFGJYUJQ.js` value changed)
- **Result: BLOCKED (enforced).** The page and modal loaded normally (the bundle isn't in the initial graph). Clicking WalletConnect fetched `appkit-UFGJYUJQ.js` and Chrome blocked it. No other `/appkit/` file was fetched, no `<w3m-modal>` appeared, and no Reown host was contacted.
  ```
  [error/security] Failed to find a valid digest in the 'integrity' attribute for resource 'http://127.0.0.1:8765/appkit/appkit-UFGJYUJQ.js' with computed SHA-384 integrity 'Initxkgxt03ghG4ppTRtXFkiDIo+ZYKTZTaSr55xIfRmBF/Yfoj+P7tx67BgfwdN'. The resource has been blocked. @ http://127.0.0.1:8765/waap-importmap-appkit-badsri.html?wc=<WC_ID>
  [error] Failed to initialize WalletConnect provider: TypeError: Failed to fetch dynamically imported module: http://127.0.0.1:8765/appkit/appkit-UFGJYUJQ.js
  [error] [spike] signin error: Cannot read properties of null (reading 'open')
  ```
- **Screenshot:** `spike/screenshots/appkit-run-d-badsri-walletconnect.png`

### (d2) SRI negative control: transitive chunk, localhost keys

- **Page:** `http://localhost:8765/waap-importmap-appkit-badsri-chunk.html?wc=<WC_ID>` (only the `http://localhost:8765/appkit/chunk-EED7ILG4.js` value changed)
- **Result: BLOCKED (enforced).** The entry and 14 sibling chunks were fetched, and the corrupted transitive chunk failed, which rejected the whole dynamic import.
  ```
  [error/security] Failed to find a valid digest in the 'integrity' attribute for resource 'http://localhost:8765/appkit/chunk-EED7ILG4.js' with computed SHA-384 integrity '0olzJINu/DuZkd4W+wVSRaOoVn29JYzVRHRcI/m3wCfvRCHGYW0guxG8vBeaYg1d'. The resource has been blocked. @ http://localhost:8765/waap-importmap-appkit-badsri-chunk.html?wc=<WC_ID>
  [error] Failed to initialize WalletConnect provider: TypeError: Failed to fetch dynamically imported module: http://localhost:8765/appkit/appkit-UFGJYUJQ.js
  [error] [spike] signin error: Cannot read properties of null (reading 'open')
  ```
- **Screenshot:** `spike/screenshots/appkit-run-d2-badsri-chunk.png`

Together, (b) (everything loads with all 272 keys present) and (d)/(d2) (a wrong value is enforced for both an entry and a relative chunk, on both origins) show the keys match the URLs the browser resolves. A key that didn't match would be silently unchecked rather than blocked, which is why the negative controls are needed.

### Option 2: stub

`spike/appkit-stub/walletconnect-unavailable.js` (1,604 bytes, `sha384-G4iNSrTPhb6u9LJ73G2IrSc2W2x6vukps74ENqFqArVD/lYMnvOixRMms24ZC3/X`) exports `createAppKit`, the 12 networks and `EthersAdapter`. Its instance's `open()` rejects with the message below; `getIsConnectedState()` returns `false`; `subscribeAccount`, `getWalletProvider` (→ `null`) and `disconnect` are no-ops. All three specifiers map to it in `waap-importmap-appkit-stub.html`, with integrity on both origins.

- **(a):** the modal showed Browser Wallet and WalletConnect, with no errors (`spike/screenshots/appkit-stub-run-a-modal.png`).
- **WalletConnect click:** `login()` rejected cleanly, the WaaP iframe hid itself, and only the stub file was fetched. No exception, no SRI error, no Reown request (`spike/screenshots/appkit-stub-run-wc-click.png`).
  ```
  [error] [spike] signin error: WalletConnect is not available on this site. Use Browser Wallet, email or Google instead.
  ```
  The host page must show that message itself; WaaP's modal does not. WaaP writes `<origin>-connected=walletconnect` to `localStorage` before calling `open()`, so the stale key survives the failure. On the next page load it did no harm: `getLoginMethod()` calls `getIsConnectedState()` → `false` and clears it.
- **(c):** after a reload, Browser Wallet → `injected`, and the signature recovered (`{"via":"window.waap","account":"0x1BE3450CcFA8Eb0e4DdC917D87d75B50b4d06744",…,"match":true}`; `spike/screenshots/appkit-stub-run-c-injected-signed.png`).

The stub cannot hide the WalletConnect button: WaaP 2.4.2's `'wallet'` method turns on both Browser Wallet and WalletConnect (19-WAAP-SPIKE.md).

## Note for the orchestrator

`spike/appkit/` adds about 4.7 MB on disk in 150 files to git: 136 `.js`, 10 `.LEGAL.txt`, two licence copies, `package.json` and `package-lock.json`. Only the 136 `.js` files are served. If that is too much for the planning tree, the bundle can be rebuilt from the lockfile and the build script above, and the hash table here is the record.

## Decision (orchestrator, 2026-11-04, per Tom's instruction to go with option 1 and bundle AppKit, with option 2 acceptable if that does not work)

Option 1 works technically but not for this project: the Reown and WalletConnect Community License is proprietary and not GPL-2.0+ compatible. It caps free use at 500 monthly active users, assigns derivative-work rights to Reown, and requires its notice and licence to ship alongside. So the bundle can't ship in `siwe_login_waap` or in this repo. 19-09 therefore uses **option 2**: `authenticationMethods` includes `wallet`, and the three `@reown/*` specifiers map to the pinned, hashed stub `spike/appkit-stub/walletconnect-unavailable.js`. Members get one Sign in window with email, Google and Browser Wallet; WalletConnect shows "not available" and the page must display that message. Option 1 stays open if Tom accepts Reown's terms and picks a host outside the module.

The 4.7 MB proprietary bundle (`spike/appkit/`) is deliberately not committed. The `waap-importmap-appkit*.html` pages reference it, and the rebuild recipe above recreates it byte-for-byte; check the result against the hash table.

19-09 note: after an `injected` login, sign through `window.waap` (the SDK swaps it for the external-wallet wrapper), not the object `initWaaP()` returned.
