# API Coverage — WaaP SDK (`@human.tech/waap-sdk`, EVM provider)

> Full coverage by default. Opt-outs are explicit, reasoned decisions.
> Surface source: docs.waap.human.tech/for-apps/methods/evm (fetched 2026-11-03) + 19-RESEARCH.md §WaaP SDK facts.
> Phase 19 use: WaaP is a wallet connector only (D-07). Its EOA signs a standard SIWE message, and siwe_login's hardened `/siwe/verify` verifies it.

| capability | decision | reason |
|---|---|---|
| initWaaP (EVM, `/evm` entry) | INTEGRATE | |
| initWaaP option `environment` (staging, production) | INTEGRATE | |
| authenticationMethods = email | INTEGRATE | |
| authenticationMethods = social | INTEGRATE | |
| authenticationMethods = wallet (external/injected wallets) | INTEGRATE | |
| authenticationMethods = phone | OPT-OUT | not needed yet: D-10 names email, social and connect-wallet only. Kept configurable in `siwe_login_waap.settings` so a later phase can turn it on with no code change |
| initWaaP option `config.allowedSocials` | INTEGRATE | |
| initWaaP option `walletConnectProjectId` | INTEGRATE | |
| styles.darkMode / showSecured / project.* branding | OPT-OUT | not needed yet: cosmetic; SDK defaults are acceptable for the sandbox UAT |
| initWaaP option `referralCode` | OPT-OUT | explicitly out of scope: undocumented in the options list; no referral programme |
| provider `login()` (modal chooser) | INTEGRATE | |
| provider `getLoginMethod()` | OPT-OUT | not needed: every Drupal login needs a fresh nonce-bound signature, so the connector never needs the cached method |
| provider `logout()` | OPT-OUT | not needed yet: the Drupal session is the authentication session; a lingering WaaP session can't log anyone into Drupal without a new single-use nonce signature (SIWE-01) |
| provider `request` `eth_requestAccounts` | INTEGRATE | |
| provider `request` `personal_sign` (EIP-191, SIWE) | INTEGRATE | |
| provider `request` `eth_signTypedData_v4` | OPT-OUT | explicitly out of scope: SIWE uses EIP-191 `personal_sign`; typed-data signing belongs to the Safe phases |
| provider `request` `eth_sendTransaction` | OPT-OUT | explicitly out of scope: members never pay gas, and login is signature-only (gas rule) |
| provider `request` `eth_getBalance` | OPT-OUT | explicitly out of scope: balances belong to Phase 21 (`EthRpcClient`) |
| provider `request` `wallet_switchEthereumChain` / `wallet_addEthereumChain` | OPT-OUT | not needed: the server supplies chainId inside the signed text, so signing needs no chain switch |
| provider `requestEmail()` | OPT-OUT | explicitly out of scope: D-11. The browser's WaaP email claim is never trusted; members type their email into siwe_login's verification form |
| provider requestSBT (kyc or phone) | OPT-OUT | explicitly out of scope: no Human ID / KYC in Phase 19 |
| provider `requestPermissionToken()` | OPT-OUT | explicitly out of scope: spending permissions belong to the gas/relayer work (GAS-01, WAAP-F3) |
| events `connect` / `disconnect` / `accountsChanged` / `chainChanged` | OPT-OUT | not needed: login is one-shot; the connector reads the address once per sign-in |
| portal() / Gas Tank | OPT-OUT | explicitly out of scope: WAAP-F3 (deferred); undocumented API |
| non-EVM chains (Sui, Solana) | OPT-OUT | explicitly out of scope: SIWE (EIP-4361) is EVM-only |
| deprecated options `useStaging`, `asyncSigning`, `waap.ethereum` | OPT-OUT | not needed: superseded by `environment`, `asyncTxs`, `waap.evm` |
| `@human.tech/waap-cli` (headless signup/login/sign) | OPT-OUT | not needed: the WaaP-EOA signature fixture is captured in the staging UAT (19-10) instead |

# API Coverage — Ethereum JSON-RPC (configured RPC, default Pocket Network portal)

| capability | decision | reason |
|---|---|---|
| eth_getCode (SIWE-03, only on signature mismatch) | INTEGRATE | |
| eth_call / eth_getBalance / receipts / other reads | OPT-OUT | explicitly out of scope: the shared read path is Phase 21 (`EthRpcClient`) |
| `eth_sendRawTransaction` / any write | OPT-OUT | explicitly out of scope: keys never touch PHP; no gas in Phase 19 |
| ENS resolution (existing `EnsResolver`, optional web3p) | INTEGRATE | |
