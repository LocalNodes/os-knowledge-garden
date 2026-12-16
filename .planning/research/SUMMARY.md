# Project Research Summary

**Project:** v4.0 Safe Group OS → Standard DAO
**Researched:** 2026-11-03, from primary sources only (spec repos, contract repos, npm registry, live Sepolia `eth_getCode` reads)
**Scope:** Targeted standards check, not the generic 4-dimension sweep. The web3 stack research from 2026-05-31 still applies and lives at `.planning/research/v3.0/`. Read it for the RPC, bignum, and client-side signing details.

## Executive Summary

Every standard the brief names exists and can be used on Sepolia today, with one exception: **no live external ERC-4824 indexer covers Sepolia.** DAOstar's registration contracts are deployed on Sepolia, but its published subgraphs (hosted indexes of blockchain events) are either on the retired Graph hosted service or return "deployment does not exist". Tom chose this judge on 2026-11-03: register through DAOstar's Sepolia contracts, then deploy DAOstar's own open-source subgraph to The Graph Studio and query it.

For governance, Snapshot supports Sepolia on its testnet hub, and the Zodiac Reality module plus the Reality.eth oracle are both deployed on Sepolia. UMA's oSnap (Optimistic Governor) is **not** deployed there. So "proposal passes and executes through the Safe" means Snapshot testnet vote → Reality.eth answer (short testnet timeout) → Zodiac Reality module executes the transaction from the Safe. That's Tom's choice from 2026-11-03.

One consequence for the roadmap: execution goes through the Reality module, so the in-app n-of-m signing flow (old v3.0 Phase 24) is **not** needed for any judge. It's deferred.

## Key Findings

### EIP-4361 Sign-In with Ethereum: Final

- Source: `ethereum/ERCs` `ERCS/erc-4361.md`. Status: **Final**, created 2021-10-11.
- The nonce is REQUIRED, at least 8 alphanumeric characters. The relying party MUST check the parsed message against expected values (`expiration-time`, `nonce`, `request-uri`, and so on). "Preventing Replay Attacks": a nonce SHOULD be chosen per session initiation with enough entropy. How nonces are generated is explicitly out of scope for the spec, so single-use and address binding are our job, which is exactly the bug.
- **Test vectors:** `spruceid/siwe` `test/*.json` contains `parsing_positive` (19 cases), `parsing_negative` (29), `verification_positive` (4), `verification_negative` (10: expired, domain binding, custom nonce, malformed or wrong signature, notBefore and issuedAt problems), plus `eip1271.json`, `valid_*` and `invalid_*` field files. **There is no replay vector.** Replay is relying-party behavior, so Phase 19 writes its own replay test and pins the spruceid vectors as a fixture (copied with a commit SHA, not fetched at test time).
- The `siwe` npm package is at 3.0.0 (2025-01).

### ERC-4824 Common Interfaces for DAOs: Review, not Final

- Source: `ethereum/ERCs` `ERCS/erc-4824.md`. Status: **Review**. The schema could still change, so pin it to the spec commit we plan against.
- `daoURI` points to JSON-LD: `@context: http://www.daostar.org/schemas`, `type: "DAO"`, `name`, `description`, `membersURI`, `proposalsURI`, `activityLogURI`, `governanceURI` (normatively a `.md`), and `contractsURI`. Fields with no value SHOULD be removed, never set to null. Each sub-document may be static or generated on request, or embedded inline (drop the `URI` suffix).
- Members are listed as `{"id": "<CAIP-10 | DID>"}`, for example `eip155:11155111:0x…` for Sepolia.
- **Registration without our own contract:** a DAO "MAY create an external registration contract", which MUST store the DAO's primary address. For us that's the Group Safe. Use the common registration factory so indexers find it. When registrations conflict, the most recent one wins.
- **DAOstar Sepolia contracts** (from `metagov/DAOstar-Documentation` "Contract Registry"; `eth_getCode` confirmed bytecode on 2026-11-03):
  - EIP4824RegistrationSummoner (entry point): `0x94eBB083b3e6c346A5115c54Ef0EA1125ED1377d`
  - EIP4824Registration: `0x9411FEC18882fE55235cd93e304D7438aD5a99b6`
  - EIP4824Index: `0xD4d107a57fddaF6A21d7D7d1411602F943e08caA`
- **Indexer status:** `metagov/daostar` `Implementations/Subgraph/daostar/networks.json` lists goerli, gnosis, optimism-goerli, mainnet, arbitrum-goerli, chapel, optimism and arbitrum-one. **Sepolia isn't listed.** The last change to that folder was 2024-06-10. The explorer's Graph Studio endpoints for gnosis and optimism returned "deployment … does not exist", and mainnet returned "Studio development indexing is unavailable". The subgraph code is open source, so adding a `sepolia` entry and deploying to Graph Studio is a small change. That needs a Graph Studio account (Tom) and possibly a Graph API key with a small query budget.
- The DAOstar explorer already reads EAS on Optimism Sepolia (`optimism-sepolia.easscan.org/graphql`), which is precedent for attestations sitting alongside 4824 data.

### Safe

- npm: `@safe-global/protocol-kit` is at **8.0.11** (2026-10-28) and `@safe-global/api-kit` at 5.0.4. **v3.0 research assumed v7 and v4, so re-check before planning Phase 21.** viem is at 2.57.x.
- Rung 1 needs only reads: owners, threshold, nonce and balances over JSON-RPC. A Safe can be created in the Safe{Wallet} web app and linked by address. In-app creation is not required by any judge.

### Snapshot + Zodiac (governance)

- Snapshot: `snapshot-labs/snapshot.js` `src/networks.json` lists `11155111` "Sepolia testnet" (`testnet: true`), and `testnet.snapshot.box` responds (HTTP 200). `@snapshot-labs/snapshot.js` is at 0.18.0. A space needs an ENS name, which on the testnet hub means a Sepolia ENS name. That's a free registration with testnet ETH, but it's an action for Tom.
- Zodiac: `gnosisguild/zodiac` `src/contracts.ts` lists SEPOLIA 11155111 as supported, with canonical (CREATE2, same on every chain) mastercopies. Live Sepolia bytecode was confirmed on 2026-11-03 for:
  - Reality module mastercopy v2.0.0 `0x4e35DA39Fa5893a70A40Ce964F993d891E607cC0` ✓
  - Module proxy factory v1.2.0 `0x000000000000aDdB49795b0f9bA5BC298cDda236` ✓
  - OZ Governor mastercopy ✓ and ERC20Votes mastercopy ✓ (the alternative path, not chosen)
  - **Optimistic Governor (UMA oSnap) v1.2.0 `0x28CeBFE94a03DbCA9d17143e9d2Bd1155DC26D5d`: no code on Sepolia ✗**
- Reality.eth: `RealityETH/reality-eth-monorepo` `packages/contracts/chains/deployments/11155111/` exists with ETH, BOND and SAFE deployments.
- `@gnosis-guild/zodiac` is at 5.0.1.

### EAS (Ethereum Attestation Service)

- Source: `ethereum-attestation-service/eas-contracts` README, Sepolia v0.26. EAS is at `0xC2679fBD37d54388Ce493F1DB75320D236e1815e` (bytecode confirmed) and SchemaRegistry at `0x0a7E2Ff54e76B8E6659aedc9103FB21c038050D0`.
- `@ethereum-attestation-service/eas-sdk` is at 2.10.0. Registering a schema is one transaction. An attestation is either onchain (gas) or offchain (signed, free). The brief says "for contributions" without saying which, so the smallest complete version is one schema with onchain attestations on Sepolia.

### WaaP (wallet as a protocol, human.tech), added 2026-11-03

- Docs: `docs.waap.human.tech`. The SDK (`@human.tech/waap-sdk`, loaded from a CDN in the sandbox module) supports email, phone, social and wallet sign-in. The key is held in a TEE, so it's non-custodial and recoverable. "Supports all EVM chains"; WaaP.xyz lists the Sepolia, Optimism Sepolia and Base Sepolia testnets.
- **Gas Tank** (`/for-apps/gastank`): a project-owned sponsor tank, configured in the Gas Tank Console and enabled with `initWaaP({ project: { projectId } })`. Putting it in `config` is silently ignored. Sponsorship applies only when the origin is on the domain allowlist AND every target is on the `[chainId, address]` allowlist. "The gas tank is not a paymaster": the user signs the unchanged transaction, the tank sends gas to their wallet, then the transaction is broadcast. So a plain EOA works without ERC-4337. **The docs don't say whether sponsorship works on testnets.** Check this before Phase 25.
- **Console availability (checked 2026-11-03):** the old developer portal `www.waap.tools` returns HTTP 200 but shows "Portal under maintenance" (Tom: down for a very long time). The docs now host a Gas Tank Console at `docs.waap.human.tech/gastank-console` (page updated 2026-09-27) with "Sign in & open my project" through a WaaP wallet. I didn't sign in (that needs Tom's wallet), so it's unverified that it works. **The docs state a 10% fee on ETH funding.** Treat the Gas Tank as an unproven third-party dependency until Tom has opened a project and seen a sponsored Sepolia transaction.
- **Sponsorable chains (from the console's own JS bundle, 2026-11-03):** Ethereum 1, Optimism 10, Base 8453, Arbitrum 42161, zkSync 324, Shape 360, World Chain 480, Linea 59144, Scroll 534352, Sui and Solana. **No testnets, so it can't sponsor on Sepolia.** v4.0 therefore uses per-community sponsor relayers (GAS-01).
- **Automation surface:** the console calls `window.waap.portal("project","init",{admin_wallet})`, `portal("gastank","get",{project_id})`, `portal("gastank","update",{projectId, settings:{transactions_allowed_to, domains_allowed, restrictions}})` and `portal("gastank","topup",{projectId})` through the WaaP wallet iframe. So a per-community tank can be created from our own onboarding page by the steward's signed-in WaaP wallet, but not from a server. `portal()` isn't in the public SDK reference, and a project is one per admin wallet.
- **Smart accounts recipe** (`/recipes/smart-accounts`): Permissionless.js v0.3 SimpleAccount (ERC-4337, EntryPoint v0.7), with WaaP as owner and Pimlico as bundler and paymaster (API key proxied server-side; Sepolia in the example). It's an alternative way to sponsor gas, plus batching. It's deferred: the Gas Tank covers gas for EOAs, and smart-account logins would need EIP-1271.
- **Sandbox `waap_login`** (`git.drupalcode.org/sandbox/proofoftom-3565239`, single commit 2025-12-31): Drupal 10/11, coexists with siwe_login through `field_ethereum_address`, and has unit, kernel and functional tests plus its own SECURITY_AUDIT.md (which flags MD5, optional CSRF and missing SRI). **Not in its audit:** `WaapAuthService::authenticate()` finds or creates and logs in a user from a client-supplied `address`. `sessionData` is optional, and `validateSession()` checks only that `login_type` and `timestamp` fields are present. There's no signature or nonce, so any address can be logged into. It's not installed in this repo (no composer or contrib match).

### Testnets, Kleros and existing DAOs: source checks (added 2026-11-04)

- **Which testnet has every part.** `eth_getCode` checks on 2026-11-04 for the Zodiac Reality module mastercopy, Zodiac module factory 1.2.0, Hats v1 and Safe 1.4.1, plus Reality.eth deployments (monorepo), Snapshot support (snapshot.js `networks.json`) and Kleros home proxies (`kleros/cross-chain-realitio-proxy`):
  - **Base Sepolia (84532): all present.** Reality.eth (ETH), Snapshot "Base Sepolia" (testnet), Kleros `RealitioHomeProxyBase` `0xd919c6Edfb458C15c12b921Cbc9F6eEf06F0E9c5` (args: Reality `0x86b6…91CB`, foreign proxy `0x7331A1512DBe2d77bc19e8D2b923fD76214c0F77` on chain 11155111), and the EAS predeploy `0x4200…0021` has code. The foreign proxy's arbitrator `0x90992fb4E15ce0C59aEFfb376460Fda4Ee19C879` has code on Ethereum Sepolia.
  - OP Sepolia: no Reality module mastercopy. Chiado: no Hats, no canonical Safe 1.4.1, not in Snapshot's list. Arbitrum Sepolia: not in Snapshot's list.
- **Raid Guild:** its handbook (`raid-guild/handbook`, `docs/dao-operations/dao-operations.md`) says it runs DAOhaus with Moloch v3 contracts on Gnosis Chain (DAO `0xf02fd4286917270cb94fbc13a0f4e1ed76f7e986`, chain `0x64`). That address has proxy bytecode on Gnosis. A code search found no `daoURI` in `HausDAO/Baal`, so Moloch v3 needs its own read adapter.
- **Aragon OSx** implements ERC-4824: `src/core/dao/IEIP4824.sol`, `DAO.sol`, `DAOFactory.sol` reference `daoURI` (code search).
- **Tom's Hats tree** (Gnosis Chain, tree 92): Hats v1 has bytecode on Gnosis (100). It's a candidate for the connect-path judge. Tom's own address is admin there, so host-check addresses must be operator keys separate from his member wallet.

### Ostrom mechanisms: source checks (added 2026-11-04)

- **Snapshot space control.** In snapshot-sequencer `src/writer/settings.ts`, only the space controller or a listed admin may change settings, and only the controller may change the admin list. In snapshot.js `getEnsSpaceController`, the controller is the address in the ENS name's `snapshot` text record if set, otherwise the ENS owner. So a Group Safe that owns the ENS name with an empty admin list is the only party that can change settings. Snapshot verifies Safe signatures through EIP-1271 `isValidSignature` on the space's network (snapshot.js `src/verify/evm.ts`).
- **Enforcement limit:** a Safe's signers can always produce a valid EIP-1271 signature off-chain (CompatibilityFallbackHandler checks owner signatures when one is supplied). So "only a passed proposal can change settings" needs a fallback handler that honours only on-chain-approved messages (`SignMessageLib.signMessage` executed by the Reality module). That's a new contract, and it needs Tom's approval and an outside review. Whether Snapshot's hub accepts such a signature is unverified.
- **Hats Protocol:** v1 at `0x3bc1A0Ad72417f2d411118085256fC53CBdDd137` has bytecode on Sepolia. Snapshot's score-api has `hats-protocol-hat-id`, `hats-protocol-hat-ids`, `hats-protocol-single-vote-per-org` and `hats-strategy`. Its README says `single-vote-per-org` gives one vote if an address wears at least one hat in a tree. There's no EAS-based Snapshot strategy; the `api*` strategies exist but would put the host's server in control of the voter list (against Ostrom 7).
- **EAS:** `AttestationRequestData` has `expirationTime` (uint64) and `revocable`, and SchemaRegistry `register(schema, resolver, revocable)` (IEAS.sol, ISchemaRegistry.sol).
- **Drupal `role_expire`:** published, 4.1.1 for `^10.2 || ^11` (updates.drupal.org).
- **Reality.eth arbitrator:** the reference `Arbitrator` is deployed for Sepolia (`packages/contracts/chains/deployments/11155111/ETH/Arbitrator.json`).
- **Kleros:** `kleros/realitio-proxy` (direct Reality arbitrator) is deployed on mainnet plus the retired kovan and rinkeby testnets only. `kleros/cross-chain-realitio-proxy` (active, last push 2026-10-10) has foreign proxies on Sepolia for questions asked on Arbitrum, Base, Optimism and Unichain Sepolia and Gnosis Chiado. **None arbitrates Reality questions on Ethereum Sepolia itself.**
- **Random draw:** the post-merge block field `mixHash` is `prevrandao` (EIP-4399). Committing to a future block number before the draw makes it reproducible from public data.

### Ostrom's eight design principles

- Primary source: Elinor Ostrom, *Governing the Commons* (Cambridge University Press, 1990), Table 3.1 "Design principles illustrated by long-enduring CPR institutions", p. 90. I didn't fetch the book online. The principle wording in `.planning/gtm/OSTROM-CHECK.md` is a paraphrase of that table and should be checked against a copy before anyone quotes it publicly.

## Implications for Roadmap

1. The SIWE replay fix comes first and gates everything with `WEB3_ENABLED`. Pin the spruceid vectors and add our own replay test, which must fail on today's code.
2. Rung 1 Safe work is reads only (the RPC client, owners and threshold, ETH and ERC-20 balances, removing mock mode). That's the smallest complete change.
3. The 4824 indexer judge needs a Graph Studio deploy of DAOstar's subgraph with a `sepolia` network entry. Budget a day for subgraph tooling.
4. The governance path is Snapshot testnet + Reality.eth + Zodiac Reality module. Reality.eth's timeout and bond are set per space or module, so use short testnet values (for example 5–10 minutes) so the judge can be run in one session. The cooldown on the Reality module is also configurable.
5. Use one EAS schema with Sepolia onchain attestations. Nothing more.
6. Defer in-app n-of-m Safe signing (old Phase 24), ENS display (old 21), and the drift UI (old 25). No judge needs them.

## Sources

- https://github.com/ethereum/ERCs/blob/master/ERCS/erc-4361.md
- https://github.com/ethereum/ERCs/blob/master/ERCS/erc-4824.md (and `assets/erc-4824/contracts/`)
- https://github.com/spruceid/siwe/tree/main/test
- https://github.com/metagov/DAOstar-Documentation/blob/main/docs/Contract%20Registry.md
- https://github.com/metagov/daostar/tree/main/Implementations/Subgraph/daostar
- https://github.com/metagov/daostar/blob/main/daostar-website/src/index.js
- https://github.com/gnosisguild/zodiac/blob/master/src/contracts.ts
- https://github.com/RealityETH/reality-eth-monorepo/tree/main/packages/contracts/chains/deployments/11155111
- https://github.com/snapshot-labs/snapshot.js/blob/master/src/networks.json
- https://github.com/ethereum-attestation-service/eas-contracts (README, Sepolia)
- npm registry (`npm view`), 2026-11-03
- Sepolia `eth_getCode` via `ethereum-sepolia-rpc.publicnode.com`, 2026-11-03
- Ostrom, E. (1990). *Governing the Commons*. Cambridge University Press. Table 3.1, p. 90.
