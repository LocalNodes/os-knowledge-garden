# First real-money network: what the facts say (2026-11-12)

**Answer.** The company behind Hats is closing, but nothing in our stack needs it. The Hats core contract cannot be changed and stays on every chain. Our Snapshot strategy reads that contract directly through Snapshot's own servers. We never call the Hats app, the docs site, the subgraph or the Hats API. Every contract we need is live with the same code on all seven candidate mainnets, and WaaP lists all seven, so the parts list does not decide the network. Our own relayer decides it: its spend cap counts `gasUsed x effectiveGasPrice + value`, and that misses the L1 data fee and operator fee on OP-stack chains (Base, Optimism, Celo). On those chains sponsored sends stay off until Phase 30. **First choice: Gnosis Chain** (fees are paid in xDAI, a dollar coin, and cost a fraction of a cent). **Second choice: Arbitrum One** (fees in ETH, a few cents).

## The table

Every "yes" in the five contract and Snapshot columns comes from an `eth_getCode` or API call made today against a keyless public RPC (publicnode.com, forno.celo.org, arb1.arbitrum.io), in addition to the repo listing named in the column header.

| Chain (id) | Hats v1 (`0x3bc1…d137`) | Safe 1.4.1 | Reality.eth 3.0 | Zodiac Reality mastercopy + ModuleProxyFactory 1.2.0 | Snapshot `hats-protocol-hat-id` | WaaP | Full fee = gasUsed x price (relayer cap works today) |
|---|---|---|---|---|---|---|---|
| Ethereum (1) | yes [R][C] | yes [S][C] | yes `0x5b7d…4E2c` [E][C] | yes [Z][C] | yes [N][Q] | yes [W] | yes |
| Optimism (10) | yes [R][C] | yes [S][C] | yes `0x0eF9…d89A` [E][C] | yes [Z][C] | yes [N][Q] | yes [W] | **no** (OP-stack L1 data fee) |
| Arbitrum One (42161) | yes [R][C] | yes [S][C] | yes `0x5D18…C4A9` [E][C] | yes [Z][C] | yes [N][Q] | yes [W] | yes (receipt `gasUsed` already includes `gasUsedForL1`) |
| Base (8453) | yes [R][C] | yes [S][C] | yes `0x2F39…60e8` [E][C] | yes [Z][C] | yes [N][Q] | yes [W] | **no** (OP-stack) |
| Polygon PoS (137) | yes [R][C] | yes [S][C] | yes `0x6057…0428` [E][C] | yes [Z][C] | yes [N][Q] | yes [W] | yes |
| Gnosis (100) | yes [R][C] | yes [S][C] | yes `0xE789…05cc` [E][C] | yes [Z][C] | yes [N][Q] | yes [W] | yes |
| Celo (42220) | yes [R][C] | yes [S][C] | yes `0x4C28…a5b3` [E][C] | yes [Z][C] | yes [N][Q] | yes [W] | **no** (Celo now runs the OP-stack fee oracle predeploy `0x42…0F`) |
| Sepolia (11155111) | yes [R][C] | yes [S][C] | in our config [C] | yes [Z][C] | yes, testnet hub [N] | yes [W] | yes |
| Base Sepolia (84532) | yes [R][C] | yes [S][C] | in our config | yes [Z][C] | yes, testnet hub [N] | yes [W] | **no** (sponsoring off in our relayer) |

Sources:
- **[R]** The Hats v1 release notes: https://github.com/Hats-Protocol/hats-protocol/releases/tag/v1
- **[C]** On-chain checks, run today:
  - The Hats runtime bytecode is identical on all 9 chains (normalised sha256 `ee4b3e80daf8794b…`, 22,102 bytes).
  - The Safe 1.4.1 L2 singleton, proxy factory and MultiSendCallOnly have code at our configured addresses on all 9.
  - The Zodiac Reality mastercopy and ModuleProxyFactory have code at our configured addresses on all 9.
  - The Reality.eth 3.0 contract has code on all 7 mainnets (16,917 bytes each).
- **[S]** safe-deployments v1.4.1 (`safe_l2.json`, `safe_proxy_factory.json`, `compatibility_fallback_handler.json`, `multi_send_call_only.json`) lists every chain above as `canonical`: https://github.com/safe-global/safe-deployments/tree/main/src/assets/v1.4.1
- **[E]** reality-eth-monorepo: https://github.com/RealityETH/reality-eth-monorepo/tree/main/packages/contracts/chains/deployments, file `<chainId>/<native token>/RealityETH-3.0.json`. These are the native-coin versions, so bonds are paid in ETH, xDAI, POL or CELO.
- **[Z]** Zodiac `src/contracts.ts`, in its `SupportedNetworks` list and `CanonicalAddresses` (realityETH 2.0.0 = `0x4e35…7cC0`, factory 1.2.0 = `0x0000…a236`): https://github.com/gnosisguild/zodiac/blob/master/src/contracts.ts
- **[N]** Snapshot's networks file lists each mainnet with a multicall address: https://github.com/snapshot-labs/snapshot.js/blob/master/src/networks.json
- **[Q]** A keyless `POST https://score.snapshot.org/api/scores` with the strategy ran without error on all 7 mainnets. I tested only a non-wearer address, so this shows the strategy runs on each chain, not that it counts a wearer.
- **[W]** The WaaP docs page "Supported chains" says the WaaP SDK supports all EVM chains. Its "Chains supported on WaaP.xyz" list names 1, 10, 100, 137, 8453, 42161 and 42220, plus Sepolia and Base Sepolia. The page was last updated September 27, 2026: https://docs.waap.human.tech/networks/evm (docs.wallet.human.tech redirects to docs.waap.human.tech).

**Typical cost to set up one group's fund today**

The gas total is an estimate, not measured, and I could find no measured setup gas in our repos. It assumes about 2M gas for:
- the Safe deploy;
- the Reality module proxy;
- mintTopHat;
- two createHat calls;
- a few mintHat calls.

Gas prices are from today's `eth_gasPrice`. ETH is $2,013 from the Chainlink ETH/USD feed read on Ethereum. POL is about $0.084 from the Chainlink MATIC/USD feed on Polygon; I did not check that feed's freshness. I did not read a CELO price.

| Chain | Gas price now | ~2M gas costs | Order of magnitude |
|---|---|---|---|
| Ethereum | ~0.3–0.4 gwei (base fee 0.31) | ~0.0008 ETH ≈ $1.6 | $1 today, $20–$50 on a busy day |
| Optimism | 0.001 gwei + small L1 fee | < $0.01 | under a cent |
| Base | 0.006 gwei + small L1 fee (sampled tx: L1 fee 9e-9 ETH) | ~$0.02 | cents |
| Arbitrum One | 0.02 gwei | ~$0.08 | cents |
| Polygon | 277 gwei | ~0.55 POL ≈ $0.05 | cents |
| Gnosis | base fee 13 wei, tips up to ~0.5 gwei | ≤ 0.001 xDAI | a tenth of a cent |
| Celo | 202.5 gwei | ~0.4 CELO | UNVERIFIED in dollars (price not read); likely cents |

**Recommendation**
- **First: Gnosis Chain.** Fees and Reality.eth bonds are in xDAI, a dollar coin, so a dollar spend cap means what it says. A group's setup costs almost nothing. The relayer's cap model already counts the whole fee there.
- **Second: Arbitrum One.** It has the same cap property, with fees in ETH at a few cents.
- **Deciding fact:** our relayer's spend cap counts only `gasUsed x effectiveGasPrice + value`. Base, Optimism and Celo charge an extra L1 data fee and operator fee, so sponsoring on them waits for Phase 30. Source: relayer `README.md` lines 94–111 and `config/networks.json` `84532._sources.sponsoring`, at ref `300e49e`.
- **Why not Ethereum:** it passes the cap test, but each group costs one to two orders of magnitude more, and the cost moves with congestion.

**Open checks I did not settle (UNVERIFIED)**
- **Stablecoin and on-ramp:** I did not check which dollar stablecoin a card on-ramp can deliver to Gnosis or Arbitrum.
- **Arbitrator:** I did not check which Reality.eth arbitrator to use on each chain.
- **ENS space names:** the relayer registers names through an ENSv2 registrar, configured on Sepolia only. A mainnet Snapshot space would need its name on Ethereum L1 whatever chain holds the fund. I did not check ENSv2 mainnet status or cost.

## 1. Hats Protocol status

**The post**
- **Title:** "Hats Protocol Is Now a Public Good". It is an X article on @hatsprotocol: https://x.com/hatsprotocol/status/2064797326728687976.
- **Date:** June 10, 2026, 19:50 UTC. The timestamp embedded in the status id gives the same time.
- **How I read it:** through the public fxtwitter mirror (api.fxtwitter.com) and r.jina.ai, not on x.com directly.
- **Press dates:** KuCoin and Bitget reported it on June 24, 2026. That is press coverage, not the post date.

**What the post says**
- **Haberdasher Labs:** being wound down.
- **Contracts:** "immutable and unowned… will remain deployed on every network where they live for as long as those networks exist." No migration and no action are needed.
- **Code:** the stack is now open source. "The decentralized infrastructure (the contracts and subgraphs) was always open source." The front-end app and "supporting middleware" are now open-sourced too.
- **Hosted pieces:** "The only thing affected… is the infrastructure we host ourselves: most prominently the Hats App and the documentation site. Both will remain online through the end of the year."
  - Read this as through December 31, 2026. The post gives no exact date.

**Not stated in the post**
- **Subgraphs:** who keeps the hosted subgraph deployments indexed or paid for after year end.
- **Not mentioned at all:**
  - the modules registry;
  - the Hats API;
  - the Snapshot strategies.

**Repo facts** (GitHub API, org `Hats-Protocol`)
- No repo has been pushed since April 15, 2026. The last two were `hats-api` and `hats-anchor-app`.
- Last pushes for the pieces above:
  - `modules-registry`: 2025-08-04;
  - `subgraph`: 2025-05-09;
  - `docs`: 2025-08-14.
- None is archived.

**Successor**
- **None named** in the post. It only says "reach out" for support.
- **Raid Guild:** RIP #236 is "RaidGuild Hats Tree – Q4 2026", open, last updated 2026-11-11: https://github.com/raid-guild/RIPs/issues/236.
  - It adds a Hat Tree Steward who would propose "a RaidGuild Hats frontend" RIP by end of Q4 2026.
  - A September 21 comment describes that RIP as "simply forking the Hats Protocol frontend UI, and getting it hosted on RaidGuild infra… to keep the frontend alive." An October 8 comment names a nominee for the role.
  - It is a proposal, not adopted as far as the issue shows. It covers only the front-end, not the subgraphs, docs, SDKs, modules registry or Snapshot strategies.
  - Any broader Raid Guild "takeover of maintenance" is UNVERIFIED.

## 2. Where the Hats core contract lives

**Official list:** the v1 release notes ([R]) name these chains:
- **Mainnets:** Ethereum, PGN, Polygon, Gnosis, Arbitrum, Optimism, Scroll, Celo, Base and Avalanche C-Chain.
- **Testnets:** Goerli, Sepolia, Holesky, Base Sepolia, Linea Sepolia, ZKsync Era Sepolia and Hoodi.

**On-chain checks**
- All 9 chains asked about return code at `0x3bc1A0Ad72417f2d411118085256fC53CBdDd137`.
- The normalised runtime bytecode is byte-identical on all 9.

**Can anyone repeat it on a new chain?**
- The release notes say every v1 deployment used a CREATE2 factory with:
  - salt `0x…4a75`;
  - name `"Hats Protocol v1"`;
  - base image URI `ipfs://bafkreiflezpk3kjz6zsv23pbvowtatnd5hmqfkdro33x5mh2azlhne3ah4`;
  - optimizer runs 10000.
- The notes also give the full constructor-argument encoding.
- The deploy script is `new Hats{ salt: SALT }(...)` in Foundry, which goes through the standard deterministic deployer `0x4e59b448…956C`. That deployer has code on Ethereum and Base.
- So anyone with the same compiler settings and constructor arguments should land on the same address, on any chain that has that deployer.
- **Two caveats:**
  - The script at the commit the notes link to (`9d1275f`) still carries the older name `"Hats Protocol v1.0"` and an older image URI. The arguments in the release notes are the ones to use.
  - This is stated by the team. I did not reproduce it by compiling.

## 3. The Snapshot strategy our code names

**Our code**
- `VotingStrategy::MEMBER_HAT = 'hats-protocol-hat-id'`, with params `{address: <Hats>, hatId: "<dotted id>"}`. Source: `src/Snapshot/VotingStrategy.php` in safe_governance at ref `0d2639e`.

**What the strategy does** (source: https://github.com/snapshot-labs/score-api/blob/master/src/strategies/strategies/hats-protocol-hat-id/index.ts)
- **It reads the chain directly.** It sends a Multicaller batch of `isWearerOfHat(address, hatId)` to `options.address` at the proposal's block. There is no subgraph.
- **Votes:** one vote if the address wears the hat, zero if not.
- **Who runs it:** Snapshot's score API, through Snapshot's own RPC providers. The strategy's author is a community contributor, and the code lives in Snapshot's repo.
- **Effect of the closure:** none. The Hats company closing changes nothing for our votes.
- **Plural variant:** `hats-protocol-hat-ids` (one vote if any of several hats) is also chain-direct.

**The one Hats strategy that does use a subgraph**
- `hats-protocol-single-vote-per-org`, which we do not use.
- It queries Hats subgraphs through `subgrapher.snapshot.org`, Snapshot's proxy to The Graph network, for chains 1, 10, 137, 100 and 42161. It falls back to a dead `api.thegraph.com` Goerli URL.
- If those subgraph deployments stop being indexed, that strategy breaks. Ours does not.

**Networks**
- **Strategy:** it has no chain list of its own. It runs on any network in Snapshot's `networks.json` that has a multicall address, which includes all 7 candidate mainnets ([N]). It ran without error on all 7 today ([Q]).
- **Our config:** the relayer config points at Snapshot's testnet hub (`testnet.hub.snapshot.org`). A real-money launch moves to the main hub.

## 4. Per-chain parts

The table above has the details: addresses, sources and costs. In short:
- **Safe 1.4.1:** canonical on all 9 chains.
- **Zodiac:** the Reality mastercopy `0x4e35DA39…7cC0` and the ModuleProxyFactory `0x000000000000aDdB…a236` are at the same addresses on all 9.
- **Reality.eth 3.0:** deployed on all 7 mainnets, at a different address per chain. Our network registry must take each chain's address from the monorepo.
  - Optimism, Base, Gnosis and Ethereum also have 3.2.
- **WaaP:**
  - The docs page above lists all 7 mainnets.
  - The SDK accepts any EVM chain through `wallet_addEthereumChain`.
  - The page marks only Aurora as "limited support".

## 5. Table and recommendation

The table and the recommendation are at the top of this file.

## 6. What in our stack depends on the closed company

**What our code calls** (safe_governance `0d2639e` and the relayer `300e49e`, read with `git grep`)
- **The Hats core contract only,** through our own RPC: `mintTopHat`, `createHat`, `mintHat` and `batchMintHats`, `setHatWearerStatus`, and the read `lastTopHatId`.
- **Hats ids:** our `HatId` codec copies score-api's encoding.
- **Snapshot:** the `hats-protocol-hat-id` strategy, run by Snapshot.
- **Images:** our hats are minted with `imageURI` `ipfs://` or empty. The contract's built-in base image URI is an IPFS CID set at deploy time. If nobody pins it, only the default hat picture is affected.

**What our code does not call**
- **Hosted services:** app.hatsprotocol.xyz, the docs site, the Hats subgraph, `hats-api`, the modules registry or the Hats SDK packages.
  - The only `hatsprotocol.xyz` reference is a README link.
- **The relayer** never calls Hats (`src/allowlist.js`).
- **Conclusion:** nothing we run breaks when Haberdasher's hosting ends.

**What "taking over maintenance" would mean**

The contracts cannot change, so there is nothing to maintain on-chain. The pieces that need someone:
1. **Hats App:** host the open-sourced front-end and its middleware, keep dependencies patched and keep the domain. This is the only piece in the Raid Guild proposal.
2. **Subgraphs:** keep the Hats subgraphs indexed on The Graph network on each chain, and pay for curation or queries. This matters for the app and for `single-vote-per-org`, not for us.
3. **Docs:** host the docs site.
4. **SDKs and modules registry:** publish fixes to `sdk-v1-core` and `modules-sdk` on npm, and review additions to `modules-registry`, a GitHub JSON list of eligibility and toggle modules.
5. **Extending to new chains:** deploy Hats to a new chain with the published CREATE2 arguments (anyone can do it), plus deploy the module factory and subgraph there.
6. **Security contact:** someone to receive vulnerability reports. The contracts cannot be patched, so the only possible response would be a warning.

**What this means for us**
- **Nothing on this list is on our critical path.**
- **Our only outside dependency for voting is Snapshot itself,** which keeps the strategy code.
- **Small hedge:** keep a pinned copy of the strategy source. If Snapshot ever dropped it, `hats-protocol-hat-ids` or a small custom strategy that makes the same `isWearerOfHat` multicall could replace it.
