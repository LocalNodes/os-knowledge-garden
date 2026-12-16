# API Coverage — Ethereum JSON-RPC (server-side reads through `EthRpcClient`)

> Full coverage by default. Opt-outs are explicit, reasoned decisions.
> Surface source: Ethereum execution-API JSON-RPC (`eth_*` namespace) as served by the registry's public RPCs (Pocket, publicnode, sepolia.base.org), checked live in 21-RESEARCH.md § Verified chain facts (2026-11-05).
> Phase 21 use: PHP reads chain state only. Signing keys never touch PHP (CONTEXT carried decision). The browser's wallet and protocol-kit keep doing create/sign/execute (D-01); this matrix covers the server's read path only.
> `eth_call` covers Safe `getOwners`, `getThreshold`, `nonce`, `VERSION` and ERC-20 `balanceOf`, `decimals`, `symbol`. Since revision 2 it also covers the Safe's `getTransactionHash` and a call to the ecrecover precompile (address 1), which 21-34 uses to verify an approval server-side (D-23, TM-34/TM-35). Both are view computations: nothing is signed or sent, and PHP still holds no key. The fee row covers `eth_feeHistory` and `eth_maxPriorityFeePerGas` too.
> Second integration rule: Base Sepolia uses the same matrix as Ethereum Sepolia. No opt-out is per network.

| capability | decision | reason |
|---|---|---|
| `eth_chainId` | INTEGRATE | |
| `eth_call` (Safe and ERC-20 view functions, Safe `getTransactionHash`, the ecrecover precompile) | INTEGRATE | |
| `eth_getBalance` | INTEGRATE | |
| `eth_getCode` | INTEGRATE | |
| `eth_getTransactionReceipt` | INTEGRATE | |
| JSON-RPC error objects (code + message, on HTTP 200 and on 4xx/5xx) | INTEGRATE | |
| Ordered fallback across a network's `rpc_urls` | INTEGRATE | |
| `eth_blockNumber` | INTEGRATE | 21-25 fixes 15 and 17: how many blocks a stored send has gone without a trace, and the range of an execution search (revised 2026-11-07; was OPT-OUT) |
| `eth_getLogs` | INTEGRATE | 21-25 fixes 15 and 17: the Safe's own ExecutionSuccess for a payment whose hash the site never got (always filtered by the Safe's address; 5,000 blocks per request, under the providers' caps; revised 2026-11-07; was OPT-OUT) |
| `eth_getStorageAt` | OPT-OUT | not needed yet: singleton/version detection uses `VERSION()`; storage-slot reads belong to later Safe phases |
| `eth_getTransactionByHash` | INTEGRATE | 21-25 fix 15: a send with no receipt that no node knows any more is dropped (revised 2026-11-07; was OPT-OUT) |
| `eth_estimateGas` / `eth_gasPrice` / fee history | OPT-OUT | explicitly out of scope: protocol-kit and the organizer's wallet estimate fees (D-03); members never see fees |
| `eth_sendRawTransaction` / `eth_sendTransaction` | OPT-OUT | explicitly out of scope: keys never touch PHP; `EthRpcClient` refuses any send method (prohibition P2) |
| `eth_sign` / `personal_sign` / `eth_signTypedData*` | OPT-OUT | explicitly out of scope: signing happens only in the browser wallet; `EthRpcClient` refuses these methods |
| `eth_getBlockByNumber` / `eth_getBlockByHash` | OPT-OUT | not needed: no block timestamps are shown; read time is the server clock |
| `eth_subscribe` / `eth_newFilter` / filter polling | OPT-OUT | not needed: refresh is a manual Form API POST with a 60 s TTL (21-RESEARCH Pattern 4); no websockets in PHP |
| JSON-RPC batch arrays | OPT-OUT | not needed yet: both providers accept arrays, but one request per call keeps typed errors per value; a later tuning phase may batch |
| `net_version` / `web3_clientVersion` | OPT-OUT | not needed: `eth_chainId` is the chain sanity check |
| Safe Transaction Service REST (`api.safe.global/tx-service/...`) | OPT-OUT | explicitly out of scope: a second, keyed, per-network dependency outside the registry (21-RESEARCH § Alternatives); owners and threshold come from `eth_call` |
