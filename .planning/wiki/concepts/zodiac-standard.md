---
title: Zodiac Standard (as documented on zodiac.wiki, archived)
created: 2026-09-12
updated: 2026-09-12
type: concept
tags: [dao, governance, self-described]
sources: [raw/archived/zw-documentation.md, raw/archived/zw-index.md, raw/archived/zw-doc-reality-module.md, raw/archived/zw-doc-bridge-module.md, raw/archived/zw-doc-delay-modifier.md, raw/archived/zw-doc-roles-modifier.md, raw/archived/zw-doc-exit-pattern.md, raw/archived/zw-doc-governor-module.md, raw/archived/zw-doc-pilot-extension.md, raw/archived/zw-doc-custom-module.md]
confidence: medium
---

# Zodiac Standard (as documented on zodiac.wiki, archived)

**The site this comes from is gone.** zodiac.wiki now redirects to the 2026 subscription product at
www.zodiac.eco, which carries none of this material — no standard, no module catalogue, no tutorials
(see [[zodiac]] for that contradiction, recorded and unresolved). Everything below is read off the
wiki's own source repo, `gnosisguild/zodiac-wiki` @ `224ff20` (2026-02-17), filed here as immutable
`raw/archived/zw-*` files. All claims are the wiki's, not ours.

## What the source says

- zodiac.wiki described Zodiac as "a collection of tools for onchain entities, built according to an
  [open standard](https://eips.ethereum.org/EIPS/eip-5005)" — **EIP-5005**. The standard, it said,
  "enables DAOs and other onchain organizations to act more like constellations, connecting
  protocols, platforms, and chains, no longer confined to monolithic designs."
  ^[raw/archived/zw-documentation.md]
- The three properties the wiki claimed for the standard: **flexible** ("module-based control of
  programmable accounts"), **un-opinionated** ("standards for programmable account interaction"), and
  **reusable** ("implementations of core and factory logic").
- The wiki addressed three audiences explicitly — **DAO Operators** (stewards/admins with a Safe, use
  the Zodiac App + operator tutorials), **DAO Members** (member tutorials), and **DAO Developers**
  (the repo and CLI). Most of the surviving detail is written for operators.
- On governance of the standard itself, the wiki's FAQ stated: "[[gnosis-guild]] is a core
  contributor to the Zodiac open standard. As an initial contributor, Gnosis Guild approves which
  submissions comply with the standard." It described that role as temporary by intent — "practices
  that will over time meaningfully distribute contribution, governance, and ownership of the value
  Zodiac produces." ^[raw/archived/zw-documentation.md]
- zodiac.wiki itself was framed as four things in one resource: documentation, a **pattern language**
  (see [[dao-governance-patterns]] and [[governance-pattern-language]]), a curated **library**, and
  **stories** of dead projects (see [[dao-failure-stories]]). ^[raw/archived/zw-index.md]

## The architecture, in the wiki's four terms

- **Avatars** — "programmable Ethereum accounts, like Safe. Avatars are the address that holds
  balances, owns systems, executes transaction; is referenced externally; and ultimately represents
  your DAO." Must expose an interface like `IAvatar.sol`. Safe is named as the reference
  implementation, but the wiki insisted the tools are "framework agnostic" and plug into any account
  implementing `IAvatar`.
- **Modules** — "contracts enabled by an Avatar that implement some decision making logic." They
  import `Module.sol`. The Custom Module tutorial gives the plain-English version: "Modules are simply
  addresses that are allowed to bypass the normal multisig logic by calling special functions,
  `execTransactionFromModule()` or `execTransactionFromModuleReturnData()`."
  ^[raw/archived/zw-doc-custom-module.md]
- **Modifiers** — "contracts that sit between Modules and Avatars to modify the Module's behavior.
  For example, they might enforce a delay on all functions a Module attempts to execute." Import
  `Modifier.sol` and expose `IAvatar`.
- **Guards** — "contracts that can be enabled on Modules and implement pre- or post-checks on each
  transaction that the Module executes… limit the scope of addresses and functions that a module can
  call or ensure a certain state is never changed by a module." Import `BaseGuard.sol`.

The Custom Module tutorial adds the three addresses a module is configured with, and why they can
differ: **avatar** (the Safe that ultimately executes), **target** (what the module calls
`execTransactionFromModule()` on — usually the Safe, "but in some cases… a modifier that sits between
a module and an avatar"), and **owner** (who may call `onlyOwner()` functions on the module). A
`setUp(bytes)` initializer plus the `ModuleProxyFactory` is what makes a module "factory friendly" —
the wiki's stated payoff being "batch deployment of a Safe, its modules, and the calls to enable the
modules into one Ethereum transaction."

## The named tools, as the wiki described them

**Modules**

- **Reality** (Gnosis Guild) — "allows onchain execution based on the outcome of events reported by
  the Reality.eth oracle." Built for Snapshot, but "framework agnostic… can enable proposal execution
  from just about anywhere." Also shipped as Snapshot's **SafeSnap** plugin. Stated benefits:
  "transforms a multisig account into decentralized community treasury" and "empowers community
  members who aren't signers on a multisig to execute transactions."
- **Bridge** (Gnosis Guild) — "allows an address on one chain to control an avatar on another chain
  using an Arbitrary Message Bridge (AMB)." The wiki's pitch: "find consensus on a chain with lower
  transaction fees while managing funds on a chain with the greater network effects." Chains named at
  the time: Gnosis Chain or Polygon to/from mainnet.
- **Exit** (Gnosis Guild) — "allows members to redeem a designated token, including an NFT, for a
  proportion of an avatar's digital assets, similar to [[moloch-dao]]'s `rageQuit()` function."
  Members use a standalone Exit App. ERC-20 and ERC-721 both supported.
- **Governor** (Gnosis Guild) — "enables an OpenZeppelin Governor contract as a Safe module… a
  multisig can seamlessly transition into a multiplayer DAO with onchain voting, while still
  maintaining flexibility and optionality." Claimed benefit: "allows a DAO to avoid future switching
  costs."
- **Custom** — not a shipped module but a build-your-own tutorial, used by the wiki to teach the
  module concept end-to-end (see the architecture notes above).
- Third-party modules the wiki listed: **Connext** (cross-domain governance), **oSnap** (UMA ×
  Snapshot, optimistic oracle), **Kleros Snapshot Module** (Kleros as arbitrator), **Safe Minion**
  (DAOhaus; lets Moloch DAOs drive a Safe, and "enables DAOs that start as a Safe to later delegate
  governance to a Moloch DAO"), **Siphon** (public function letting anyone trigger a debt-position
  paydown), **Tellor**, and **Usul** (Seker Factory DAO; swappable voting contracts).

**Modifiers**

- **Delay** (Gnosis Guild) — "enforce a time delay between when a module initiates a transaction and
  when it can be executed by an avatar." The wiki's third stated benefit is the governance-relevant
  one: "provides DAO members an opportunity to exit or fork before a proposal is executed."
- **Roles** (Gnosis Guild) — "an onchain permissions module for smart accounts… extend secure
  transaction permissions to any address through customizable roles." Scoping covers allowed
  addresses, then functions on those addresses, then parameter values, plus whether delegate calls
  and ETH value are permitted. v2 added "rate and threshold limits" and a Roles Toolkit (TypeScript
  SDK + subgraph). The wiki notes its own operator tutorial was still v1 when the site froze.
- Third-party modifiers: **Badger Access Control** and **SecretDelay** (both Kolektivo forks of Roles
  and Delay). BAC swaps Zodiac's internal delegate record for an external ERC-1155 "Badger" NFT
  check; SecretDelay adds hash-only secret proposals and a signer-approved acceleration path "where
  certain transactions may need to be private or expedited in the event of an emergency."

**Guards**

- **Scope** (Gnosis Guild) — "limit the scope of the addressable functions with which its owners can
  interact."
- **MetaGuard** (Cardstack) — register multiple guards under one guard so an avatar can run several
  checking processes.

**Extension**

- **Zodiac Pilot** — a Chromium browser side-panel tool. "Combines modular batching, programmable
  permissions, and a built-in sandbox environment to simulate transactions before they're sent
  onchain", simulating via Tenderly virtual testnets. Its four terms: **Pilot Signer** (the signing
  EOA), **Safe Account** (the account acted on), **Route** ("a configured account path that defines
  how a Pilot Signer can interact with a Safe Account"), and **Batch**. Pilot is the intended partner
  of Roles: a delegate with a role batches and simulates before submitting.

## Operator detail worth keeping

- **Reality's four timers, in order.** An answer is submitted → `Timeout` runs (and resets on each new
  answer); at zero the answer finalises → `Cooldown` runs; at zero `Expiration` starts and the
  transaction is executable until it lapses. `Bond` is the minimum stake for an answer, and "new
  answers must be submitted with double the previous bond."
- **Reality's three security requirements**, stated by the wiki as conditions for safe use, not
  suggestions: (1) "multiple independent parties monitoring calls to `addProposal()`", (2) "a long
  `questionTimeout` for people to post bonds (48+ hours)", (3) "a high enough `minimumBond` to
  disincentivize malicious proposals." It also tells operators to monitor the
  `ProposalQuestionCreated` event, and names `markProposalAsInvalid()` as the avatar's veto —
  "a Safe could be set as the mod's owner, which would allow its signers to veto transactions."
  ^[raw/archived/zw-doc-reality-module.md]
- **Roles is built in three moves**: create a role (named by index, e.g. "Role #1"), add **members**
  (addresses the role is assigned to), add **targets** (what members may call on the avatar's behalf).
  Each target carries an execution type — `None`, `Send`, `DelegateCall`, or `Both` — then per-function
  allow/revoke, then per-parameter conditions. The tutorial twice warns that edits are not saved until
  "Create Role" / "Update Role" is clicked. ^[raw/archived/zw-doc-roles-modifier.md]
- **Delay** takes just two parameters: `Cooldown` (wait before executable) and `Expiration` (how long
  that window stays valid).
- **Exit** takes one: the `Token Contract Address` of the redeemable ERC-20 or ERC-721. Members
  redeeming nothing specific "receive a proportion of the Safe's native asset"; NFT exits divide "a
  Safe's assets equally per NFT among an entire NFT collection" against circulating supply.
- **Governor** setup is two stages — a voting token (existing ERC20Votes-compatible, or deploy a new
  ERC-20 or ERC-721), then the OZ Governor contract: `Voting Delay` and `Voting Period` in **blocks**,
  `Proposal Threshold` (tokens needed to propose) and `Quorum (%)`. The wiki reassures operators these
  "can be changed later".
- **Bridge** takes three: the AMB contract address for the chain pair, the controller contract address
  on the far chain, and the `Chain Id`.
- Every operator tutorial runs through the **Zodiac App inside Safe** (`APPS` → Zodiac), and every one
  was written against the **Rinkeby** test network — a dead chain, so the screenshots and addresses are
  historical.

## Open questions and debates

- **The standard's stewardship was stated as an intention, not a mechanism.** The wiki says Gnosis
  Guild "approves which submissions comply" and will distribute that over time; it never says how, on
  what schedule, or to whom.
- **The wiki does not reconcile "anyone can contribute" with the security posture.** Modules could be
  PR'd in by anyone, while the docs themselves were admin-editable only.
- **Monitoring is assigned to nobody.** Reality's first security requirement needs "multiple
  independent parties" watching, but the source names no party, no funding for it, and no fallback if
  watchers lapse — a live version of the who-guards-the-guards problem that
  [[emergency-multisig-governance]] records elsewhere in this wiki.
- **Nothing in the archived docs addresses the 2026 product.** The last commit is 2026-02-17; whether
  these contracts still exist under the subscription platform is not answered by any source here.

## Related

- [[zodiac]] — the entity page, including the contradiction between this archived standard and the
  2026 product site
- [[gnosis-guild]] — the wiki's initiator and self-declared "core contributor… keeper of the standard"
- [[dao-governance-patterns]] — the pattern library that lived on the same wiki
- [[governance-pattern-language]] — the method behind that library
- [[dao-failure-stories]] — the stories section of the same wiki
- [[moloch-dao]] — the named model for the Exit module's `rageQuit()`
- [[emergency-multisig-governance]] — the veto/monitoring trade-off Reality's security requirements
  and Delay's exit window speak to

## Source

`raw/archived/zw-documentation.md` · `raw/archived/zw-index.md` ·
`raw/archived/zw-doc-reality-module.md` · `raw/archived/zw-doc-bridge-module.md` ·
`raw/archived/zw-doc-delay-modifier.md` · `raw/archived/zw-doc-roles-modifier.md` ·
`raw/archived/zw-doc-exit-pattern.md` · `raw/archived/zw-doc-governor-module.md` ·
`raw/archived/zw-doc-pilot-extension.md` · `raw/archived/zw-doc-custom-module.md`

All from `https://github.com/gnosisguild/zodiac-wiki` @ `224ff2067317d4a849fd14ce7aa4921d3fae3f2e`
(2026-02-17), the source repo of the now-redirected `https://zodiac.wiki/` · ingested 2026-09-12.
