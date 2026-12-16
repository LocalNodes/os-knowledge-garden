> **Correction, 2026-11-24 (lead):** the owner says a funding round is a real-money feature: QF obviously assumes users have already figured out how to add real money to their wallets, so this would be a real-money thing, not practice money. Read every "practice money" or test-network objection below as dropped. The other findings stand.

# QF round options for a community Safe (checked 2026-11-24)

Web research only. Nothing was signed up for and no one was contacted. Confidence levels: H = read in a primary source (official docs or code), M = secondary source or inference from primary sources, L = a single weak source.

## Answer in five lines

1. Octant v2 does run real quadratic funding (QF: a matching pool split so that many small donors count for more than a few big ones), using its "Proper QF" maths. Its own rounds, however, run only on Ethereum mainnet, in WETH, with a role-gated "new round" wizard, projects drawn from its Atlas registry (2 to 25 per round), and half of every wallet donation burned.
2. "Set it up on Octant and deep-link" is therefore **not realistic** for us today. We cannot create a round there without being granted a role. Our groups would have to become Atlas projects. Members would need mainnet ETH for fees and a Human Passport score. Their WaaP wallets cannot connect to the Octant site at all.
3. Octant's contracts can be used without anyone's permission. A factory deploys an `OctantQFMechanism` that takes any ERC-20 token and an allowlist of voters, and the deployer (it could be our Safe) owns it. But the factory is mainnet-only, there is no hosted page for such a round, and we would have to drive the round from our own pages.
4. I found no hosted, self-serve, live QF tool that fits a community of 20 to 300 members. Gitcoin's Grants Stack was shut down in May 2025. Allo is in maintenance mode. Giveth and Flow State QF rounds are run for you, with fees of at least 15% and 5%. clr.fund has been dormant since 2024 and MACI was archived in 2026. Techne's Buoy and love.fund are still pilots.
5. My recommendation (my own judgement): compute QF ourselves. It is about 20 lines of maths, a fixed USDC pool in the community Safe, member donations made on our pages (signatures or sponsored transfers), and one batch payout from the Safe. If we want an outside, verifiable record, use a Snapshot quadratic vote with a member allowlist or an Allo v2 pool. Revisit Octant once its "communities run their own rounds" promise ships on an L2 with open round creation.

## Would a deep link work for our members?

Our members have a WaaP wallet only ("Wallet as a Protocol", from human.tech; email sign-in, keys held in the service's secure hardware). They have no extension and no seed phrase, hold no coins for fees, and practise on test networks. So three checks decide whether a link to another site works.

**WaaP facts that apply to every option**

- **A WaaP wallet works on another site only if that site has built in the WaaP software kit, or if we host a "bridge" page.** WaaP is integrated per site, so it is not an extension that other sites detect. WaaP's own recipe shows an app (here, us) wrapping the WaaP wallet with Reown WalletKit so that it acts as a WalletConnect wallet. The member then pastes a "wc:" link from the other site into our page, and our page signs the requests. The recipe declares mainnet, Base and Arbitrum. [docs.waap.human.tech/recipes/walletconnect](https://docs.waap.human.tech/recipes/walletconnect) (H). I found no hosted "WaaP wallet" app that offers this out of the box (not found).
- **Fee sponsorship does not follow the member to another site.** WaaP's "Gas Tank" pays fees only when the requesting site's origin is on our domain allowlist, which WaaP checks on its server, and only when the target contract is allowlisted for that chain. Every other transaction is paid by the user. [docs.waap.human.tech/for-apps/gastank](https://docs.waap.human.tech/for-apps/gastank) (H).
  - Through a bridge page that we host, the requesting origin would be ours, so sponsorship might apply if we allowlist the other platform's contracts. This is my inference and has not been tested (M).
- **"Testnet transactions are never sponsored."** On every chain, a test-network practice round therefore means each member needs some test ETH in their wallet. We could send it to them from a faucet; it costs nothing, but it is an extra step. Same source (H).
- **Every user also has a personal gas tank**, which they fund themselves. Same source (H).

**Per option**

| Option | (1) Wallets its site accepts | (2) Who pays fees | (3) Test network? | Does "link out" work for our member? |
|---|---|---|---|---|
| Octant voting app (epoch.octant.app) | WalletConnect wallets (MetaMask, Rabby, Rainbow named); Safe Apps support is documented for the locking app only. [getting-started](https://docs.octant.app/docs/users/getting-started/) (H) | Voter: one Ethereum mainnet transaction to commit the contribution, then free signed ballots. [Session's how-to](https://getsession.org/session-octant-privacy-round) (H) | Not found; the docs mention only mainnet | **No.** No WaaP; mainnet fee and mainnet money; Passport check on wallet donations (a fresh WaaP wallet has no history score); burn; role-gated round creation |
| Octant contracts (self-deployed) | Our own pages | `signupWithSignature` and `castVoteWithSignature` exist, so we could relay and sponsor ([code](https://github.com/golemfoundation/octant-v2-core/blob/develop/src/mechanisms/TokenizedAllocationMechanism.sol)) (H) | No official testnet factory; open source, so we could deploy on Sepolia ourselves (M) | Only if we drive it from our own pages |
| Giveth QF | MetaMask, WalletConnect, Safe (from inside the Safe app). [docs.giveth.io/gettingstarted](https://docs.giveth.io/gettingstarted) (H) | Donor pays the fee for each donation transaction (H) | Not found | **No** (needs the bridge, and the member needs coins). Rounds are run by Giveth anyway |
| Flow State: Flow QF | RainbowKit, which offers WalletConnect. [architecture](https://docs.flowstate.network/developers/architecture) (H) | Donors open streams themselves (they pay) | OP Sepolia is in the network list (H) | **No.** Not self-serve; donors need coins |
| Flow State: Flow Councils (not QF) | RainbowKit / WalletConnect (H) | "For many rounds, we'll sponsor network transaction fees"; NFT-holder claims are paid by Flow State. [voting](https://docs.flowstate.network/flow-councils/voting) (H) | OP Sepolia exists in code; councils are documented on Arbitrum, Base, Celo and OP mainnets (H) | **Partly**: works through a bridge page if they sponsor the fees. Not QF |
| Gardens v2 (not QF) | ConnectKit (WalletConnect). [package.json](https://github.com/1Hive/gardens-v2/blob/main/apps/web/package.json) (H) | Member pays for staking and support transactions (M) | Yes: Sepolia, Arbitrum Sepolia, OP Sepolia in `configs/chains.tsx` (H) | **No** without the bridge and member coins |
| Snapshot (quadratic vote type) | Injected, WalletConnect, Coinbase, Safe, Sequence; supports smart-account signatures (EIP-1271 and EIP-6492). [faq](https://docs.snapshot.box/faq) (H) | **Free**: votes are signed messages (H) | Yes, testnet.snapshot.box (needs a Sepolia ENS name) (H) | **Yes, through our bridge page** (only a signature is needed). Payout is still a separate Safe transaction we make |
| EasyRetroPGF (self-hosted) | RainbowKit plus sign-in with Ethereum. [package.json](https://github.com/gitcoinco/easy-retro-pgf) (H) | Ballots are stored in its own database (free); payout via Allo is a transaction the admin makes (H) | Yes, any network the attestation service EAS runs on, including testnets (H) | We would host it, so we could add WaaP; still retro-funding, not QF |
| clr.fund | Its own app; WalletConnect support not checked | Contributor pays for each MACI message (M) | Sepolia added in v5.2 (H) | **No** (dormant, and needs coins) |
| Allo v2 contracts | Our own pages | Whoever sends the transaction; we can sponsor (M) | Testnet deployments exist (Allo 2.1 preview on Sepolia, [docs](https://docs.allo.gitcoin.co/)) (M) | Only if we drive it from our own pages |
| Our own QF (baseline) | WaaP on our pages | Sponsored by us on mainnet; on testnet we hand out test ETH | Any test network | Yes; this is our own flow |

Plain conclusion: for a WaaP member with no coins, the only "link out" that works is a gasless signature vote (Snapshot) reached through a WalletConnect bridge page that we would build. Everything that moves money has to run from our own pages, or the member must first be given coins.

## Numbered findings

### 1. What Octant v2 is, who runs it, which networks

- **What it is.** A "modular onchain funding stack". Capital providers (organisations holding the money) park funds in yield vaults or stream them, and the yield or the stream goes to allocation mechanisms such as token-weighted voting or QF. [FAQ](https://docs.octant.app/docs/developers/faq/) (H)
- **Who runs it.** Golem Foundation; the code is at github.com/golemfoundation (H). "At launch, the first Capital Provider using Octant v2 is the Golem Foundation." [users doc](https://docs.octant.app/docs/users/understanding-capital-providers-and-their-communities/) (H)
- **Networks.** Every shared address in the docs is on Ethereum mainnet. [deployed addresses](https://docs.octant.app/docs/developers/getting_started/deployed-addresses/) (H) Green Goods runs Octant vault contracts on Arbitrum One, so the code runs elsewhere when you deploy it yourself (see 7).
- **QF is a real mechanism.** These are the pieces:
  - **Tokenized Allocation Mechanism (TAM).** A shared round lifecycle (sign up, propose, vote, finalise, queue, redeem) with hooks you can swap out. [TAM intro](https://docs.octant.app/docs/developers/tokenized_allocation_mechanisms/introduction-to-tam/) (H)
  - **`ProperQF`.** "Capital-constrained" QF: payout = Σc + α·((Σ√c)² − Σc). Here c is each donation and α (alpha) scales the match to fit the pool. [ProperQF](https://docs.octant.app/docs/developers/smart_contracts/ProperQF/), [blog](https://octant.build/blog/how-do-you-quadratically-fund-the-proper-way) (H)
  - **`QuadraticVotingMechanism`.** Built on ProperQF: one vote per proposal, and casting W votes costs W² of voting power. [ref](https://docs.octant.app/docs/developers/smart_contracts/QuadraticVotingMechanism/) (H)
  - **`OctantQFMechanism`.** Adds sign-up access modes: NONE, ALLOWSET (allowlist) or BLOCKSET (blocklist). [ref](https://docs.octant.app/docs/developers/smart_contracts/OctantQFMechanism/) (H)
  - **`AllocationMechanismFactory`.** `deployOctantQFMechanism(...)`; "Caller becomes mechanism owner". The mainnet factory is at 0x30B9…3ACE. [ref](https://docs.octant.app/docs/developers/smart_contracts/AllocationMechanismFactory/) (H) Whether that particular deployed factory exposes the OctantQF function was not checked against the on-chain bytecode (see the "unverified" list).
  - **Yield-donating strategies (YDS).** ERC-4626 vaults (the standard token-vault interface) that mint the profit to a donation address. They need a trusted keeper (a bot or role that calls `report()`). [YDS intro](https://docs.octant.app/docs/developers/yield_donating_strategy/introduction-to-yds/) (H)
- **The hosted voting app is a separate system.** epoch.octant.app uses a registry contract, a "sequencer" service that posts ballots as blobs (a cheap Ethereum data format), and a zero-knowledge proof (made on the Succinct network) that checks the tally on-chain. [Epoch 12 recap](https://octant.build/blog/breaking-down-epoch-12) (H) Nothing found shows that app rounds are factory-deployed mechanisms (not found).

### 2. Can a third party create its own round?

**Hosted app (epoch.octant.app): no, not self-serve.**

- "The wallet needs the round creator role." A separate "community admin" permission is needed to save the round's name and description. [Creating a Funding Round](https://docs.octant.app/docs/users/octant-voting-app/creating-a-funding-round/) (H)
- Projects must have applied through Atlas, and a round takes 2 to 25 of them, so we cannot just paste 5 to 30 Safe addresses (H).
- The pool is WETH, transferred from the creator's wallet when the round is published (H).
- "Only one round can be open in the connected registry at a time." (H)
- The burn token and the anti-sybil policy (protection against one person using many wallets) "cannot be configured by the wizard alone"; you confirm them "with the team responsible for the round's deployment and services". (H)
- Setup steps (H):
  1. Name the round.
  2. Pick projects.
  3. Read the explainer.
  4. Set the pool.
  5. Set dates (voting window between 1 hour and 90 days; payout delay between 1 hour and 30 days).
  6. Choose how voters fund their votes.
  7. Approve the registry.
  8. Create the round (the pool moves here).
  9. Authorise the sequencer.
  10. Open the round.
- How the round creator role is granted, what it costs, minimum pool size, and whether a Safe can run the four-transaction publish: **not found**.
- Octant says v2 is "open for any foundation, any DAO", but in the same breath describes treasury vaults, and says "we can of course help". [Ethereum TV interview, Jun 2026](https://ethereumtv.co/talks/future-public-goods-funding-octant-v2-direct-gallardo-ranjan) (M)
- The app lists only two rounds (Epoch 12, 200 WETH; Epoch 13, 100 WETH), both Golem-funded. I saw no third-party round, which is not proof that none exist. [epoch.octant.app scrape](https://epoch.octant.app) (H)

**Raw contracts: yes, permissionless, but bring your own everything.**

- Anyone can call the factory, and the caller becomes owner, so the owner can be a Safe (H).
- The asset is any ERC-20: `AllocationConfig.asset`. [code](https://github.com/golemfoundation/octant-v2-core/blob/develop/src/mechanisms/BaseAllocationMechanism.sol) (H)
- `finalizeVoteTally()` is owner-only. Queueing is open to anyone. Recipients redeem their shares within a time window (H).
- How the matching pool gets in: it appears to be tokens held by the mechanism and counted through a "total assets" hook (M). Gas and keeper needs beyond the owner's finalise call were not measured.
- There is no hosted UI for such a mechanism (not found).

### 3. Must it be yield, or can it be a fixed stablecoin pool?

- **Hosted app.** A fixed WETH pool, transferred from the creator's wallet; it is not yield-based (H). Octant's own pools happen to come from staking yield (H).
- **Contracts.** Any ERC-20, so a fixed USDC pool is possible in principle (M; not tested). Yield vaults are optional and separate (H).
- Octant also supports a "Safe Linear Allowance" module that streams a fixed amount from a Safe. [FAQ #8](https://docs.octant.app/docs/developers/faq/) (H)

### 4. Who can vote, and what sybil protection is used?

**Hosted app.** Two ways to fund a vote (H):

- **"Accrued rewards."** Only for people who locked GLM, Golem's token, or another supported token. All of it counts.
- **Wallet ETH or WETH.** Half counts as voting power and half is swapped to GLM and burned. In Epoch 13 this path needed Human Passport (a "proof you are a person" score): a wallet-history score of at least 50 or a stamps score of at least 5. [participating](https://docs.octant.app/docs/users/octant-voting-app/participating-in-a-funding-round/)

There is no per-round member allowlist in the wizard (not found).

**Contracts.** The allowlist mode `ALLOWSET` reads an `AddressSet` contract that the owner fills in, so voters can be limited to our member addresses (H). Other gates such as Hats (on-chain role tokens) or token gating would need a custom hook. They are possible in principle; not found ready-made.

### 5. A stable URL per round, plus embeds, SDK or API

- Yes for the hosted app: `https://epoch.octant.app/rounds/<round-id>` (a 32-byte id), and a results page at `https://octant.build/impact/rounds/<id>`. [example](https://octant.build/impact/rounds/0x571ce2d50458a52eabb85e44ffd19151d9acd263ca4cdff491404d635387b77a) (H)
- Embed widget or public round API: not found. Contracts have published ABIs and Solidity docs (H).

### 6. Audits and how proven it is

- **Spearbit/Cantina review of core, mechanisms, QF and regen** (Jul to Sep 2025): 59 issues, including 2 High, both fixed. [PDF](https://docs.octant.app/assets/files/spearbit_audit_core-2316ffa149806469bd1d88d458ebef46.pdf) (H)
- **Other reviews:** a Cantina competition plus fix review, and Bailsec on the strategies (fixes still landing in Apr to May 2026). [security page](https://docs.octant.app/docs/developers/security_audits/), [PR #417](https://github.com/golemfoundation/octant-v2-core/pull/417) (H)
- **Runtime Verification**, Feb 2025, on the earlier "Dragon" code: one High was listed as "not addressed by client" in that version (H). The code has changed a lot since.
- **Track record:** two real v2 rounds. Epoch 12 had 203 voters, 25 projects and 81.9 of 200 WETH used. Epoch 13 had 379 voters, 13 projects and 100 of 100 WETH used. [Epoch 13 results](https://octant.build/impact/rounds/0x571ce2d50458a52eabb85e44ffd19151d9acd263ca4cdff491404d635387b77a) (H)
- **Vaults:** Gitcoin ($1M) and Shutter ($1.2M) deployed treasury into them. [Gitcoin case study](https://gitcoin.co/case-studies/from-one-off-rounds-to-ongoing-impact-gitcoin-s-new-sustainable-funding-model) (H)
- **Incidents:** none found in one search (L to M). Audit status of the voting app's sequencer and proof program: not found.

### 7. How Green Goods uses Octant

Green Goods creates one Octant ERC-4626 vault per asset for each "garden" when the garden is minted. Funders deposit and can withdraw their principal. The yield is minted as vault shares to a "Yield resolver" contract, which splits it between the garden's Cookie Jar (spending money), purchases of Hypercert fractions, and a Juicebox treasury backing GOODS. It is used as an endowment, not as QF. Its local fork mode runs on Arbitrum One with "the deployed vault contracts". [green-goods docs/builders/integrations/octant.mdx](https://github.com/greenpill-dev-guild/green-goods/blob/develop/docs/docs/builders/integrations/octant.mdx) (H for the flow; M that these are their own Arbitrum deployments).

### 8. Alternatives (late 2026)

- **Gitcoin Grants Stack: dead.** Shut down at the end of May 2025. [GG24 page](https://gitcoin.co/campaigns/gitcoin-grants-24-gg24) (H) Gitcoin now runs rounds through partners, such as GG24's QF on Giveth (H).
- **Allo Protocol v2: maintenance mode.** The contracts are still live and "permissionless pool creation" works on mainnet and several L2s. [gitcoin.co/apps/allo-protocol](https://gitcoin.co/apps/allo-protocol) (H) Repo last pushed 2025-04 (H).
- **Allo Capital: being wound down** ("in its final wires", Oct 2026). [Techne update](https://gov.gitcoin.co/t/october-2026-techne-update-techne-gets-a-name-a-pilot-and-a-launch-date/25394) (H) The allo-kit "simple grants" QF tutorial repo was last pushed 2025-06 (H).
- **Techne Buoy: a pilot.** "Local money" app, with QF folded in as a feature; targeted for November. Broad Techne launch now "tentatively Q3" of next year (H). Not usable today.
- **love.fund: an early plan.** Gitcoin's planned mainstream funding brand; first pilot idea is "fiat QF for local nonprofits"; a 10% fee was discussed. [stewards notes Nov 2026](https://gov.gitcoin.co/t/transition-stewards-meetings-notes/25349?page=2) (H) Not usable.
- **Giveth QF: alive, partner-run, not self-serve.** Matching uses COCM (cluster matching that discounts groups of related donors) plus Passport. Giveth does a 2 to 3 week fraud review, and "a minimum of 15% of each matching pool" funds Giveth's operations. Many chains. [docs.giveth.io/quadraticfunding](https://docs.giveth.io/quadraticfunding) (H)
- **clr.fund plus MACI: dormant.** MACI (Minimal Anti-Collusion Infrastructure) hides votes using zero-knowledge proofs. clr.fund was last pushed 2024-08 (H). MACI repo archived after v3 (Jun 2026) (H). Needed a trusted "coordinator" to run the proofs (H).
- **Gardens v2: alive, self-serve, but conviction voting, not QF.** Conviction voting means support grows the longer it stays put. Its "Quadratic" setting is only vote weighting. Seven mainnets plus testnets; Passport scorer; council Safe; no protocol fee. [repo](https://github.com/1Hive/gardens-v2) (H)
- **Flow State: alive; QF is not self-serve.** Flow QF (streaming QF) is run with you ("aren't self-serve"). Flow Councils are self-serve streaming budget votes with an allowlist, not QF, with a 5% fee on the pool stream. Arbitrum, Base, Celo and OP mainnets. [Flow QF](https://docs.flowstate.network/flow-qf), [forum](https://forum.superfluid.org/t/season-6-ideas-established-project-flow-state/1673) (H)
- **Updraft: alive, but not QF.** Idea and solution crowdfunding with "funder rewards" for early backers. Arbitrum, UPD token. [guide](https://guide.updraft.fund/updraft/basics/funding-a-solution) (H)
- **Snapshot quadratic voting: alive, self-serve, gasless.** Has a whitelist strategy for allowlists. It only produces percentages; the payout is a separate Safe transaction. [voting types](https://docs.snapshot.box/proposals/voting-types), [strategies](https://docs.snapshot.box/user-guides/voting-strategies) (H) Note that voting power comes from a strategy rather than money given, so this is quadratic voting (QV) splitting the pool, not QF with real donations.
- **EasyRetroPGF: self-hostable, stale.** Retro funding: allowlisted "badgeholders" vote, payout via Allo. Repo last pushed 2025-05 (H). Not QF.
- **Hypercerts-based, Deep Funding, qf.fun or other "QF in a box" tools:** not searched in depth, so not verified.

### 9. Recommendation (my judgement, not a sourced finding)

For 20 to 300 members and a pool of a few hundred to a few thousand dollars:

- **Least work and least risk: build it ourselves.** Members give small amounts (or signed pledges) to group Safes from our pages, with fees sponsored. We compute capital-constrained QF in our own code (the alpha formula from Octant's ProperQF, so it is fair when the pool is small) and publish the table. The community Safe then pays the matches in one batch transaction.
  - Sybil control (stopping one person acting as many) comes free, because voters are already known members (one WaaP wallet per verified account).
  - Collusion ("I give to yours, you give to mine") matters more than privacy at this size. Use a per-group match cap and COCM-style discounting of tightly linked donors, as a later addition.
  - Gas is one Safe transaction per round plus sponsored donations.
- **If we want an external, verifiable record:** a Snapshot quadratic vote with a member whitelist (gasless, testnet available), reached through a WalletConnect bridge page, and then the Safe pays out.
- **Octant later:** worth a second look if (a) round creation opens beyond the creator role, (b) it runs on an L2 with stablecoins, and (c) wallet donations stop requiring a burn, or a members-only allowlist mode reaches the app. Deploying `OctantQFMechanism` ourselves on mainnet only to use its maths is not worth the gas and audit exposure at this pool size.

## Comparison table

| Option | Status | Self-serve? | Networks | Sybil approach | QF? | Fits a WaaP member? |
|---|---|---|---|---|---|---|
| Octant voting app | Alive (2 rounds) | No (round creator role, Atlas) | Ethereum mainnet | Passport on wallet path; GLM lockers exempt | Yes (ProperQF) | No |
| Octant contracts | Alive, audited | Yes (factory) | Mainnet factory; self-deploy elsewhere | Allowlist / blocklist address set | Yes | Only from our pages |
| Gitcoin Grants Stack | Dead (May 2025) | n/a | n/a | n/a | n/a | n/a |
| Allo v2 | Maintenance mode | Yes (contracts) | Mainnet plus L2s, Sepolia | Pluggable | Yes (donation-voting strategy) | Only from our pages |
| Techne Buoy / love.fund | Pilot / plan | No | Not found | Not found | Planned | Unknown |
| Giveth QF | Alive | No (partner-run, at least 15% fee) | Many EVM chains, Stellar | Passport plus COCM plus manual review | Yes | No |
| clr.fund + MACI | Dormant / archived | Self-host | Arbitrum, Sepolia | BrightID / Semaphore | Yes (private) | No |
| Gardens v2 | Alive | Yes | 7 mainnets plus testnets | Passport, council | No (conviction voting) | With bridge plus coins |
| Flow State Flow QF | Alive | No | Arbitrum, Base, Celo, OP | Not found | Yes (streaming) | No |
| Flow State Flow Councils | Alive | Yes (5% fee) | Arbitrum, Base, Celo, OP (+OP Sepolia) | Allowlist, NFT, GoodDollar | No | With bridge, if they sponsor fees |
| Updraft | Alive | Yes | Arbitrum | None (money-weighted) | No | No |
| Snapshot QV | Alive | Yes | Many; testnet hub | Whitelist and other strategies | QV only; payout manual | Yes, via bridge (gasless) |
| EasyRetroPGF | Stale (2025) | Self-host | EAS chains plus testnets | Badgeholder allowlist | No (retro) | If we host it |
| Our own QF | n/a | Ours | Any | Member accounts | Yes | Yes |

## Could not verify

- How the Octant round creator role is granted, its cost, any minimum pool size, and whether a Safe can do the publish transactions.
- Whether the mainnet `AllocationMechanismFactory` (0x30B9…) bytecode includes `deployOctantQFMechanism`; the docs warn that its registry does not match the code.
- Any Octant test-network deployment, embed or API.
- Audit status of the voting app's sequencer and proof program. A full incident history for Octant v2 (only one search done).
- Exactly how the matching pool is funded in a self-deployed `OctantQFMechanism`, and the gas cost of a full round.
- Whether Green Goods runs its own Arbitrum deployment of Octant contracts or Octant's.
- Whether WaaP Gas Tank sponsorship applies to transactions relayed through a WalletConnect bridge page we host (inferred from the origin rule, not tested).
- Whether any third-party QF site has the WaaP kit built in (none found).
- clr.fund's wallet connectors. Hypercerts-based QF, Deep Funding, qf.fun and similar tools (not researched).
