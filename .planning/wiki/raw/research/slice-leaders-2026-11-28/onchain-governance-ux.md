---
source_url: (many; each claim carries its own link in the body)
title: Research notes, onchain-governance-ux
ingested: 2026-11-28
sha256: 520b0529282b0898a285065ae4065e324d0d7da7624a377d6b55a0c1168ff7d8
fetch_note: Our own research notes, written 2026-11-28 by a research agent from public pages read through a summarising fetch tool. Quoted labels are second-hand; nobody saw the live apps. Not a publisher's text.
---
# Onchain governance and treasury tools: UX reference notes (Snapshot, Safe{Wallet}, Aragon, Tally, Gardens, Hats, Commons Stack)

Research date: 2026-11-28. Evidence quality varies and is flagged. Limits of this pass: several official doc pages returned 404/403/429 (Snapshot proposal-states and quorum pages, Aragon token-voting docs, Safe queue UI article, Tally proposal page, Commons Stack's "Automating Ostrom" article on Medium). Where I could only see a search-engine summary of a page, I say so. I did not run a live walkthrough of any app, so button and status wording below is only what docs or pages quote.

Important state-of-the-world fact: **Tally shut down in March 2026**, so it is a historical reference, not a live one.

---

## 1. Core objects, proposal-to-execution flow, and status/button wording, per tool

### Takeaway
All of these tools share one skeleton: an object (space, Safe, DAO, garden, hat tree) holds members, rules and money, and a proposal moves through Pending/Active/Closed-style states into a pass/fail result. They differ in what "execution" means: Snapshot executes nothing by itself, Safe collects signatures, Aragon and Tally/Governor-style tools attach executable actions to the vote, Gardens pays out when accumulated "conviction" crosses a threshold, and Hats stores roles only. The wording is almost entirely crypto-native (nonce, delegate, quorum, queue, conviction, wearer), which is the main jargon surface for non-crypto members.

### Cited Findings

**Snapshot (off-chain, gasless voting)**
- Snapshot's docs describe it as an offchain, gas-free voting platform; core objects are Spaces, Proposals, Strategies (how voting power is calculated) and Delegation — [Snapshot docs home](https://docs.snapshot.box/)
- Proposal creation form: Title (required), Body (Markdown), Discussion link, "Execution" (only if the space has a treasury configured); right sidebar has Voting system, Choices (For / Against / Abstain pre-filled for basic voting), Labels, and Timeline (start/end dates) — [Snapshot docs: create a proposal](https://docs.snapshot.box/user-guides/create.md)
- Voting power is fixed at a "Snapshot block number" auto-filled at creation; tokens acquired after creation do not count toward that proposal. Power comes from the voting strategies configured in space settings (max 4 strategies, 12 on upgraded spaces) — [Snapshot docs: create a proposal](https://docs.snapshot.box/user-guides/create.md)
- Voting types include single choice, weighted and quadratic, each proposal can pick its own — [Snapshot docs: create a proposal](https://docs.snapshot.box/user-guides/create.md); ranked-choice and basic voting (where abstaining still counts toward quorum) are described in an older guide — [Snapshot user guide: voting types](https://bonustrack.gitbook.io/user-guides/proposals/voting-types) (older; third-party mirror of Snapshot docs)
- Votes are signed messages with no gas; IPOR's docs note a voter can change their vote before the period ends by choosing again and signing a new message — [IPOR DAO docs](https://docs.ipor.io/ipor-dao/ipor-dao-governance/snapshot-formal-governance)
- Quorum and thresholds are per-space settings, not a Snapshot standard. Examples in DAO docs: Gnosis requires at least 75K GNO cast "For" and "Majority For + quorum NOT met = Fails quorum"; Morpho's quorum is 500,000 MORPHO and abstentions are not counted; Gitcoin 2.5M GTC — [Gnosis how to vote on a GIP](https://docs.gnosis.io/docs/Tutorials/how-to-vote-on-a-gip), [Morpho governance](https://docs.morpho.org/governance/vote), [Gitcoin Governance Manual](https://manual.gitcoin.co/governance-processes/voting/off-chain-voting)
- The TEC handbook describes a quorum of at least 10% of supply participating including at least 10 unique voters — [TEC handbook](https://token-engineering-commons.gitbook.io/tec-handbook/governance/voting-tools-and-methods/snapshot)
- Proposal states in Snapshot data are active, closed, pending (Nansen defines Active as "still open to voting" and Closed as "closed to voting"); "pending" is not defined in the sources I could open — [Nansen governance data catalog](https://docs.nansen.ai/data/data-catalog/governance)
- Snapshot X is the onchain variant (voting power computed on-chain, EVM and Starknet) — [Snapshot docs home](https://docs.snapshot.box/)

**Safe{Wallet} (multisig treasury app)** (details in section 3)
- Core objects: a Safe account, owners/signers, a threshold, a nonce-ordered transaction queue, address book, modules (allowance/spending limits), and (newer) Workspace and Policies — [Safe Help: spending limits](https://help.safe.global/en/articles/40842-set-up-and-use-spending-limits), [Safe: Workspace announcement](https://safe.global/blog/introducing-workspace-the-onchain-operating-environment-for-treasury-teams)
- Flow: propose, collect confirmations, execute; only the transaction whose nonce equals last executed nonce + 1 can execute — [Safe Help: transaction queue](https://help.safe.global/en/articles/40818-transaction-queue) (search result summary; the page body I fetched only covered nonce ordering)

**Aragon (current app, OSx; the "app-next" / "Aragon App")**
- The Aragon App lists proposals with statuses seen on live proposal pages such as Active, Executable, Executed, Rejected, and shows support percentage and minimum participation; actions "execute only if the vote succeeds" — [example Aragon app proposal page](https://app-next.aragon.org/dao/ethereum-mainnet-0xE3554d26A6BE2D2DF942975BDD06B8513b29efD6/proposals/0x73182d6a68d417ceb339800a90073e37b24901ee6109c3b704397fe09aa71021-0xF52658F65fADB561BCbaCC9D27C361210b453609-4) (search-result summary of the page, not a direct read)
- Governance is built from plugins: Token Voting (power proportional to token holdings or delegated), Multisig (approval from a predefined member list), Admin (one address can create and immediately execute), and a Staged Proposal Processor that chains plugins into stages (example: multisig, then token vote, then admin) — [Aragon docs: Token Voting](https://docs.aragon.org/token-voting/1.x) (via search summary), [aragon/osx README](https://github.com/aragon/osx), [Aragon staging protocol docs](https://stg.protocol-doc.aragon.org/plugins/) (staging site; verify against production)
- A proposal "packages the calldata with a human-legible description and gives time for stakeholders to vote" — [Aragon blog: Beyond Proposals Pt. I](https://blog.aragon.org/beyond-proposals-pt-i-automation-and-the-art-of-not-governing/)
- UX changes shipped in 2025: the Action Builder was "streamlined into a single smart bar" and shows only actions the process can execute (to reduce proposals that fail to execute); a Permissions panel gives "a clear view of roles"; a "Process Details" page shows each governance process's rules — [Aragon Product Digest 003](https://blog.aragon.org/product-digest-003-private-voting-fine-grained-permissions-and-smoother-flows/)
- Also 2025: private voting via MACI and OSx contracts upgradable from the app UI — [Aragon Product Digest 001, May 2025](https://blog.aragon.org/product-digest-001-may-2025/) and [Digest 003](https://blog.aragon.org/product-digest-003-private-voting-fine-grained-permissions-and-smoother-flows/) (search summaries)
- Aragon's own thesis: because proposal volume "scaled with organizational activity, human attention did not," routine actions should run through pre-approved "policy plugins" and proposals should be kept for exceptions — [Aragon blog: Beyond Proposals Pt. I](https://blog.aragon.org/beyond-proposals-pt-i-automation-and-the-art-of-not-governing/)

**Tally (shut down; historical)**
- Tally announced on 2026-03-17 that it was shutting down; the app began winding down at end of March; reason given: "there isn't a venture-backed business in governance tooling for decentralized protocols, at least not yet"; claimed track record over $1B processed, over $80B value protected, over a million site users — [Tally newsletter: Tally is shutting down](https://newsletter.tally.xyz/p/tally-is-shutting-down)
- Tally's proposal page showed a "Vote onchain" button while a proposal is active; if the Governor has no Timelock, proposals need no queueing and can be executed as soon as they pass — [Tally docs: proposal page](https://docs.tally.xyz/tally-features/navigating-the-tally-platform/proposal-page) (search-result quote; page itself 404'd on fetch)
- Governor-style lifecycle (what Tally surfaced): Pending, Active, Defeated, Succeeded, Queued, Executed, plus Canceled and Expired — [Onyx governance docs: proposal state](https://docs.onyx.org/governance/proposal-state) and [Chainscore glossary](https://www.chainscorelabs.com/glossary/dao-governance-and-voting-systems/proposal-lifecycle-systems/proposal-state) (generic OpenZeppelin-style definitions, not Tally-specific)
- Successor tooling: Agora acquired Boardroom in Jan 2025; Blockful is pitching ENS DAO tooling as a replacement — [crypto.jobs summary of the Tally wind-down](https://crypto.jobs/news/tally-governance-platform-winds-down-operations-affecting-major-defi-protocols); [Agora's open-source app](https://github.com/voteagora/agora-next) (MIT, active)

**Gardens (1Hive Gardens v1 and Gardens v2) with conviction voting**
- Conviction voting: members stake tokens on proposals and "accumulate conviction over time"; "the only thing token holders have to think about is whether or not they support something"; "there is no downvoting"; "the fewer funds they ask for, the less support required" — [1Hive Gardens docs: Conviction Voting](https://1hive.gitbook.io/gardens/on-chain-governance/garden-framework/conviction-voting)
- A Garden has three pillars: Conviction Voting, the Community Covenant (a decentralised social contract) and Celeste (dispute resolution) — [1Hive Gardens docs](https://1hive.gitbook.io/gardens/on-chain-governance/garden-framework/celeste) (via search summary)
- Gardens v1 challenge flow wording: a challenged proposal shows a "SETTLEMENT PERIOD" timer; the proposer can settle or click "Raise to Celeste", then "Create Dispute"; failing to act forfeits part or all of the proposal deposit to the challenger and removes the proposal; a link in the "Disputable Action" box tracks the dispute — [Gardens docs: Raise to Celeste](https://1hive.gitbook.io/gardens/actions-for-community-members/disputes/raise-to-celeste)
- Gardens v2 (announced 2024): conviction-voting "pools" that can be tied to funding or used for signalling only (which can trigger onchain or offchain actions); weight per member can be fixed (equal), unlimited (tokens staked), or quadratic (square root of stake); pool parameters are managed by an admin "Council Safe"; communities pick a Safe address as a "Tribunal" to rule on disputes (composable via Zodiac); optional community registration fee; uses Allo Protocol for funding and Gitcoin Passport for sybil resistance; runs on Arbitrum, Optimism, Gnosis Chain, Polygon — [Introducing Gardens v2](https://paragraph.com/@gardens/introducing-gardens-v2)
- The current docs describe Gardens as "a bottom-up governance framework for web3 ecosystems" with initial focus on "Conviction Voting, Quadratic Voting, and Streaming Proposals" — [Gardens docs](https://docs.gardens.fund)
- I could not retrieve the status labels or button wording of the Gardens v2 app; see Gaps.

**Hats Protocol app** (details in section 4)
- Core objects: Hats (roles as ERC-1155 tokens), Hats tree rooted in a Top Hat, wearers, admins, eligibility and toggle modules — [Hats docs](https://docs.hatsprotocol.xyz/)

**Commons Stack**
- Describes itself as three modules: a Token Bonding Curve for a commons fund, a Conviction Voting module for "funding decision making," and a request-funding app built with Giveth; tagline "changing tragedy into festival by realigning incentives" — [Commons Stack docs](https://dgov.gitbook.io/commons-stack)
- Token Engineering Commons (TEC) is the live example, using an augmented bonding curve plus conviction voting — [Gitcoin mechanism: augmented bonding curve](https://gitcoin.co/mechanisms/augmented-bonding-curve)

### Inferences
- A friendly design can borrow Snapshot's structure (title, body, discussion link, choices, timeline, execution block) but should hide "voting strategy," "snapshot block," "quorum" and "voting system" behind plain statements such as "Everyone who was a member on [date] can vote" and "At least N members must take part."
- The Governor state list (Pending, Active, Succeeded, Queued, Executed, Defeated) contains states that only exist because of technical constraints (timelock queue). A member-facing flow likely needs only: Draft, Open for voting, Passed, Waiting period, Paid/Done, Did not pass.
- Aragon's own "attention did not scale" argument supports automating routine payments under pre-agreed limits (see spending limits) rather than a vote for each.

### Gaps
- Snapshot's own docs on quorum, proposal states (including what "pending" means) and delegation were not retrievable; quorum details come from individual DAOs' docs.
- No direct read of the live Aragon App, Gardens v2 app or Hats app screens; wording for those is from docs/blogs only. A browser walkthrough would close this.
- Tally's official lifecycle labels were not retrievable (docs page 404); the app is wound down.

---

## 2. How a passed vote becomes a payment (Snapshot + oSnap / Zodiac Reality, Aragon, Safe, Gardens)

### Takeaway
There are three bridging patterns: (a) "trust the multisig": vote signals, signers pay by hand (default Snapshot); (b) "optimistic": a bond and challenge window protect an automatic Safe execution (oSnap, Zodiac Reality/SafeSnap); (c) "vote is the execution": actions are attached to the proposal and run when it passes (Aragon, Governor/Tally). Gardens adds (d) continuous payout from a pool when conviction crosses a threshold, with a covenant challenge as the brake. For a community site where the group fund is a Safe, the closest analogue is (b) or (c) with the site's backend as the proposer/executor so members never see bonds or gas.

### Cited Findings

**oSnap (UMA) on Snapshot + Safe**
- oSnap is a Safe module with rules for judging a Snapshot proposal. Setup: add the "oSnap by UMA" plugin to the Snapshot space, add the Safe treasury, activate oSnap from the treasury tab — [UMA oSnap quick start](https://docs.umaproject.org/developers/osnap/osnap-quick-start) (via search summary)
- Gitcoin's proposal text: after the vote, "any address can post a bond (2 WETH) for a challenge period (1 to 3 days)" and propose the transactions onchain; UMA's bot normally does this and covers gas, after checking the vote passed and met minimum voting period and quorum; a disputed proposal cannot execute; UMA token holders vote only on how bonds are divided; "no fees to use oSnap"; the stated rationale is that bot execution "is faster than waiting for multi-sig signers" — [Gitcoin governance forum: oSnap for treasury distributions](https://gov.gitcoin.co/t/proposal-adding-osnap-for-gitcoin-treasury-distributions/17263/1) (a proposal, not final deployed parameters)
- Pass criteria for oSnap requests: "FOR + AGAINST + ABSTAIN ≥ Required Quorum" and "FOR > 50% × (FOR + AGAINST + ABSTAIN)"; the challenge period length is set in the Safe module's advanced settings; anyone can review requests in the Optimistic Oracle dApp "Verify" tab, which shows bond amount, challenge end time, a dispute button, a link to the Snapshot proposal and the oSnap rules; "Disputed requests can not be executed no matter how UMA resolves the dispute" — [UMA docs: oSnap proposal verification](https://docs.uma.xyz/resources/osnap/osnap-proposal-verification.md)
- One forum commenter argued oSnap adds trust dependencies on Snapshot, UMA token holders and the multisig — [Gitcoin forum thread](https://gov.gitcoin.co/t/proposal-adding-osnap-for-gitcoin-treasury-distributions/17263/1)
- Adopters named: Across, ShapeShift, CoW DAO, Gitcoin — [UMA oSnap](https://uma.xyz/osnap) and [CoW DAO CIP-30](https://forum.cow.fi/t/cip-30-implementing-osnap-for-optimistic-governance-in-cow-dao/1776) (search summaries)

**Zodiac Reality module (SafeSnap) on Snapshot + Safe** (older design, 2021-era; oSnap largely supersedes it in docs)
- The Safe executes transactions only when a Reality.eth question about the Snapshot result is answered "yes (1)"; a minimum bond is required, challengers must post double the previous bond; a timeout (example 48h) then a cooldown (example 24h) pass before anyone can call executeProposal; during cooldown the Safe can dismiss the proposal; Snapshot's docs advise a substantial bond, an arbitrator, a long cooldown and monitoring — [Zodiac wiki: Reality module operator tutorial](https://gnosisguild.github.io/zodiac-wiki/index.php/Reality_Module:_Operator_Tutorial.html) and [Snapshot user guide: SafeSnap Reality](https://bonustrack.gitbook.io/user-guides/plugins/safesnap-reality) (via search summary; parameters vary per deployment)

**Aragon**
- Actions are attached to the proposal and run if the vote passes; pages show "Executable" then "Executed" — [Aragon app proposal page](https://app-next.aragon.org/dao/ethereum-mainnet-0xE3554d26A6BE2D2DF942975BDD06B8513b29efD6/proposals/0x73182d6a68d417ceb339800a90073e37b24901ee6109c3b704397fe09aa71021-0xF52658F65fADB561BCbaCC9D27C361210b453609-4) (search summary)
- Action Builder shows only what the governance process is permitted to execute, to prevent proposals that fail at execution — [Aragon Product Digest 003](https://blog.aragon.org/product-digest-003-private-voting-fine-grained-permissions-and-smoother-flows/)

**Safe**
- Passing a vote is not part of Safe; payment is propose, confirm until the threshold, then execute. Once fully signed, any connected address can execute — [Tenderly: how to secure multisigs](https://blog.tenderly.co/how-to-secure-multisigs-with-transaction-simulations) (via search summary)
- Spending limits let a chosen address (need not be a signer) spend a capped amount of a token without further signatures; transfers over the limit fall back to the normal threshold — [Safe Help: spending limits](https://help.safe.global/en/articles/40842-set-up-and-use-spending-limits)

**Gardens**
- Funding proposals pass when accumulated conviction crosses a threshold that grows with the amount requested; a proposal can be challenged against the Covenant, settled, or raised to Celeste; if Keepers find it compatible, "on-chain execution continues. If not, the proposal is blocked" — [Gardens docs: Conviction Voting](https://1hive.gitbook.io/gardens/on-chain-governance/garden-framework/conviction-voting), [Gardens docs: Celeste](https://1hive.gitbook.io/gardens/on-chain-governance/garden-framework/celeste)

### Inferences
- oSnap and Reality both make a Safe "obey" a vote only after a public waiting window. For ordinary members the equivalent plain-language state is something like "Passed. Payment held for 48 hours so anyone can object" without any mention of bonds or oracles.
- Aragon's "show only actions the process may execute" is directly reusable: the proposal form should only offer payment types the group's rules and fund permissions allow.
- Safe spending limits are the most natural way to let a role-holder make routine payments within an agreed cap while larger sums go to a vote.

### Gaps
- No primary source on current oSnap parameters in live use in 2026 (window lengths, bond sizes vary per DAO); the Gitcoin figures are from a proposal.
- I did not find how Snapshot's UI words the oSnap "request / challenge / execute" stages (bonustrack gitbook redirected and was not read).

---

## 3. Safe{Wallet} specifics: queue, confirmations, simulation, spending limits, address book, history

### Takeaway
Safe's UX is built around a nonce-ordered queue where "confirm" and "execute" are separate acts, with Tenderly simulation and Blockaid scanning as safety layers, and spending limits (now under "Policies") as the way to avoid signatures for routine spends. Its own materials admit that the signing step is where most risk and confusion sit (raw data, hashes, nonce conflicts).

### Cited Findings
- Queue semantics: each transaction gets a nonce; only the one at last executed nonce + 1 can run; Execute appears only when enough signatures exist and it is the lowest nonce; several proposals can share a nonce and executing one invalidates the others — [Safe Help: transaction queue](https://help.safe.global/articles/5444195122-transaction-queue) (nonce ordering confirmed on fetch), [Safe Help: same-nonce conflicts](https://help.safe.global/articles/9901464751-why-are-transactions-with-the-same-nonce-conflicting-with-each-other) (via search summary)
- "Reject" (onchain): any signer can click Reject in the expanded transaction to replace it with a different transaction at the same nonce or cancel with an empty transaction; this needs a small fee and other signers' confirmation. "Delete" (offchain) removes it from the queue and only the proposer can do it; deleted transactions can still be executed if someone copied the signed data, so Safe recommends replace/cancel for fully signed ones — [Safe Help: reject and delete](https://help.safe.global/articles/3608612277-reject-and-delete-transactions)
- Stuck transactions: the only way to get rid of one is to create another transaction at the same nonce — [Safe Help: speed up stuck transactions](https://help.safe.global/articles/3820562824-how-to-speed-up-transactions-that-get-stuck) (via search summary)
- Transaction detail fields signers are told to check: To, Value, Data (labelled "Raw data"), Operation ("call" vs "delegate_call"), Nonce ("index of the next transaction you want to execute"); the help article tells users to verify these in the signing wallet and with external tools — [Safe Help: basic transaction checks](https://help.safe.global/en/articles/276343-how-to-perform-basic-transactions-checks-on-safe-wallet)
- Simulation and warnings: Tenderly simulation shows "what will happen, step by step" before signing; Blockaid scans dApp interactions; alerts are yellow ("potentially risky... proceed if you understand the risk") or red ("highly suspicious or known malicious... strongly advises against"); a "GS013" error can limit the full check — [Safe Help: Safe Wallet security with Tenderly and Blockaid](https://help.safe.global/articles/3902870017-safe-wallet-security-with-tenderly-blockaid)
- Spending limits (current Help Center text, last updated 2026-10-05): created under Policies, "Add policy → Spending limit"; fields: "Which Safe Account does this apply to?", Spender (from address book or pasted), Token, Limit amount, Frequency ("One time" or recurring); review screen lists the technical actions `addDelegate` and `setAllowance`; policy shows **Pending** until its transaction executes, then **Active**; an open limit shows remaining amount and reset time per token and "Enforced by" linking to the allowance module; the first limit deploys and enables the allowance module; gas can be sponsored on paid plans; limits cap amount per token only and do not restrict destination addresses; above-limit transfers need the normal threshold — [Safe Help: set up and use spending limits](https://help.safe.global/en/articles/40842-set-up-and-use-spending-limits)
- Address book: saved names show when selecting recipients, reviewing transactions and in transaction history; there is a local address book (per browser/app) and a shared workspace address book; an older article said address books live in browser local storage so clearing data deletes them — [Safe Help: address book](https://help.safe.global/articles/9590725697-address-book) and [older version](https://help.safe.global/en/articles/231974-address-book) (via search summaries)
- Release notes mention a "tx queue redesign" (#3104) and a redesigned approval editor (#3614) in v1.27.0 and a fix for address overflow in history (#3315) (dates not confirmed) — [safe-wallet-web releases](https://www.github.com/safe-global/safe-wallet-web/releases)
- Safe Research on trust in the UI: "A large share of perceived security and trust still lives in Wallet UIs"; "Before signing a transaction, it is merely raw transaction data that needs to be carefully examined"; wallets pass an assessed "walkaway test" only "for tech-savvy users at the moment" — [Safe Research: The Future of Self-Custody Wallets](https://safefoundation.org/blog/safe-research-the-future-of-self-custody-wallets)
- Safe Q2 2026 report: Safe Labs/Research plan to connect Enterprise Workspace and Security Hub with onchain policies, spend limits and transaction controls in Q3 (planned, not delivered); Fordefi added Safe-initiated approvals with "decoded transaction intent" in June — [Safe Ecosystem Foundation Q2 2026 report](https://safefoundation.org/reports/q2-2026)
- A security-blog account of the "last signer" problem (anecdote, not a study): the final signer sees others already signed and may rush to avoid slowing the team — [OneKey: if you can't read it, don't sign it](https://onekey.so/blog/ecosystem/if-you-cant-read-it-dont-sign-it-why-signature-transparency-matters-in-web3)
- Ethereum Foundation's Clear Signing / ERC-7730 effort targets "What You See Is What You Sign" — [OneKey summary](https://onekey.so/blog/ecosystem/ethereum-foundations-clear-signing-standard-aims-to-end-blind-signing-risk-on-ethereum-20260513045204/) (secondary source)

### Inferences
- The "2 of 3" count is the only part of the multisig model non-crypto members readily understand; nonce, "Raw data", "delegate_call", `setAllowance`, Reject-versus-Delete and "same nonce conflict" are all places they would get lost. A site that proposes, confirms, executes and cancels on their behalf should show sentences ("Alex asked to pay $200 to Print Shop; 2 of 3 approvals needed; you have approved") and never nonces.
- Because limits do not restrict destination, a role-holder with a spending limit can send the capped amount anywhere; a friendly design would pair a limit with a named purpose and visible record.
- The Pending/Active labels on a spending-limit policy are a good model for "set up but not yet in force" states.

### Gaps
- I could not read the exact wording of the queue rows (e.g. "1/2", "Confirm", "Execute") from an official page; the fetched help article covered nonce ordering only.
- No published usability study of Safe's queue or confirmations was found (see section 6).
- Whether Safe{Wallet} supports passkey-owner Safes in the app UI was not checked here (Q2 report does not mention passkeys).

---

## 4. Roles: Hats Protocol (who holds which role, what it allows)

### Takeaway
Hats models a role as a token ("hat") worn by an address inside a tree; the tree itself shows authority (each hat's admin is another hat), and each hat carries separate "responsibilities" and "authorities." The Hats app wording ("My Hats," "Hat Wearers," "Edit Tree") is unusual but the idea of a per-person view of "what I wear and what it lets me do" is directly reusable.

### Cited Findings
- A wearer's status requires all of: a balance of 1 of the hat's token, the hat is active, and the wearer is eligible; two controllers decide this: the eligibility address (is a wearer in good standing) and the toggle address (is the hat active) — [Hats Protocol docs and contract reference](https://hats-protocol.github.io/hats-protocol/print.html) (via search summary)
- Every hat's admin is another hat; the root is a Top Hat, usually worn by the DAO; a tree can go 14 levels below the top hat — [Hats Protocol docs](https://hats-protocol.github.io/hats-protocol/print.html) (via search summary)
- Hats are ERC-1155 tokens that "can bundle responsibilities, permissions, and incentives"; wearers can renounce but not transfer a hat; admins create roles, assign them and modify permissions; accountability relationships let one agent evaluate another's performance and revoke misused hats; permission categories listed: control of funds, voting power, access to data and channels, code publishing, organisational identity — [Hats docs home](https://docs.hatsprotocol.xyz/)
- App wording: "Edit Tree"; a hat's "Wearers" section accepts addresses or ENS names or a .csv in one transaction; sidebar "Hat Wearers"; wearers open "My Hats" to see the "responsibilities and authorities attached to each," and from there can renounce, create child hats beneath hats they wear, and edit mutable hats they administer; "Max Wearers" is a per-hat setting — [Hats docs: adding wearers](https://docs.hatsprotocol.xyz/using-hats/adding-wearers)
- Starting a tree: connect a wallet, "Create a new tree," add name/image/description, build roles in Edit mode and deploy onchain — [Hats mirror: How to create your first hats](https://hats.mirror.xyz/uJO3Lwj0ycPDKjl5pxFIt8XVolYeVGY-L8R64g1sTDQ) (via search summary)
- Hats has a Zodiac module so a Safe can be governed by hat-wearers rather than named signers — [hats-zodiac repo](https://github.com/Hats-Protocol/hats-zodiac) (LGPL-3.0)
- Named users: EigenDAO, RareDAO, TreasureDAO; Optimism Fractal's Hats Tree won a hackathon prize — [PushDAO forum post](https://gov.push.org/t/discussion-advancing-pushdao-progressive-decentralization-council-development-with-hats-protocol/1764), [Optimism Fractal Season 4 thread](https://gov.optimism.io/t/optimism-fractal-season-4/8707/11)
- Aragon's Permissions panel ("A clear view of roles"; assign "by function and contract") is a second reference for "who can do what" — [Aragon Product Digest 003](https://blog.aragon.org/product-digest-003-private-voting-fine-grained-permissions-and-smoother-flows/)

### Inferences
- Hats separates three questions a community site must also separate: who holds the role, what it lets them do (authorities), and what is expected of them (responsibilities), plus who can take it away. A member profile with a "My roles" card listing these in plain sentences is the transferable pattern.
- "Hat is active" (toggle) is the useful idea that a role itself can be paused without removing the person (for example a treasurer role suspended during an audit).
- Non-transferability matters for a community: roles are granted and revoked by the group, not traded.

### Gaps
- No screenshots or live read of the Hats app tree view; how the tree is drawn is not described in the docs I could read.
- No sourced adoption number (hats or trees created) and no direct confirmation of the licence for the app front-end (only the protocol contract repo, see section 7).

---

## 5. Gardens, conviction voting and Commons Stack: Ostrom principles, covenant, Celeste, signalling

### Takeaway
Gardens and Commons Stack are the only tools here that explicitly set out to encode commons governance (Ostrom). In Gardens, the interface expresses it as: a Covenant members sign up to, a "support only, no downvote" staking model, a challenge-and-settle step with a deposit, and Celeste jurors as the last resort. Independent academic commentary treats the Ostrom claims as the projects' own, not tested.

### Cited Findings
- Commons Stack's essays say its design patterns weave Ostrom's principles into a community (while calling them non-prescriptive) and one essay maps the stack onto Ostrom's eight principles, e.g. the augmented bonding curve as an economic boundary between the commons and the outside world — [Commons Stack: The Commons Are Coming](https://medium.com/commonsstack/the-commons-are-coming-6c89b6fa12a3), [Commons Stack: Automating Ostrom](https://medium.com/commonsstack/automating-ostrom-for-effective-dao-management-cfe7a7aea138) (page itself returned 403; this is from a search-engine summary only, so the full principle-by-principle mapping is not captured here)
- The augmented bonding curve sends a portion of each buy/sell to a community-governed funding pool and charges an exit tribute to discourage short-term speculation — [Gitcoin: augmented bonding curve](https://gitcoin.co/mechanisms/augmented-bonding-curve)
- Conviction voting is "time-weighted voting where support grows in power the longer it's staked," protecting against last-minute swings and short-lived surges; it runs continuously so needs less administrative overhead than seasonal allocation rounds — [Introducing Gardens v2](https://paragraph.com/@gardens/introducing-gardens-v2)
- The Gardens v2 launch post does not mention Ostrom or discuss UX beyond the overhead point — [Introducing Gardens v2](https://paragraph.com/@gardens/introducing-gardens-v2)
- Covenant and Celeste: the Community Covenant is "the social contract that encodes the community's vision and shared values onchain," unchanged from v1; Celeste is "the interface for a DAO's shared values, beliefs, and hopes," a BrightID-integrated fork of Aragon Court that is "only invoked in exceptional circumstances"; randomly chosen BrightID-verified humans (Keepers) rule on whether a disputed action fits the covenant; even small holders can challenge — [Introducing Gardens v2](https://paragraph.com/@gardens/introducing-gardens-v2), [Gardens docs: Celeste](https://1hive.gitbook.io/gardens/on-chain-governance/garden-framework/celeste)
- Initial Celeste ruling takes about 7 days; either side can top up deposit and escalate to a larger Keeper group — [Gardens docs: Raise to Celeste](https://1hive.gitbook.io/gardens/actions-for-community-members/disputes/raise-to-celeste)
- A worked example of the covenant in use: 1Hive Celeste Dispute #7 held that splitting a funding proposal into several smaller ones to make them pass bypasses the intent of conviction voting; it led 1Hive to change the Covenant and conviction-voting parameters — [Celeste Dispute #7](https://1hive.gitbook.io/celeste/keepers/precedence-library/dispute-7)
- Community signalling: Gardens v2 signalling-only pools and equal-weight (fixed) voting; the "Tribunal" Safe can replace Celeste jurors — [Introducing Gardens v2](https://paragraph.com/@gardens/introducing-gardens-v2)
- Independent view (2025 perspective article, not an empirical test): says Commons Stack's applying of Ostrom is "the project's claim," notes Aragon Court jurors who do not vote lose stakes, and flags weak support for collective-choice arrangements, monitoring, graduated sanctions and boundaries when only token holders vote — [Esposito, Tse and Goh, Frontiers in Blockchain, 2025](https://www.frontiersin.org/journals/blockchain/articles/10.3389/fbloc.2025.1538227/full)
- Gardens' proposal parameter changes can use TAO Voting, a quorum-based vote with a "quiet ending" period, separate from conviction voting — [1Hive Gardens docs (search summary)](https://github.forks.workers.dev/1Hive/gardens-v2/blob/main/README.md) (secondary; verify)

### Inferences
- The Ostrom principles the interface actually expresses are: clear boundaries (who is a member, optionally with a registration fee or sybil check), proportional equivalence (more funds requested means more support needed), congruence with local conditions (covenant text written by the community), conflict resolution (settle first, tribunal or Celeste second) and graduated sanctions (deposit at risk). Monitoring and collective choice are weaker: the Gardens docs I found do not describe how members see who is watching what.
- A friendly adaptation is a short readable "house rules" page that members must accept to join (covenant), plus "Raise a concern" on any payment proposal that opens a settlement window before funds move; the group's chosen reviewers (a Tribunal Safe equivalent) rule if no settlement.
- "No downvoting" and "just show support" is a simple mental model; but the idea of "conviction" building over time needs a progress-bar-in-words explanation ("support has been building for 5 days; needs about 3 more").

### Gaps
- I could not read the Commons Stack Ostrom essay directly, so an eight-principle mapping with exact wording is not available here.
- No screens or exact status labels for Gardens v2 (e.g. what a pool proposal shows while conviction builds); docs.gardens.fund index had only navigation.
- No source found on Praise or cadCAD use in the interface (outside the search scope that returned results).
- Whether Celeste has been used in Gardens v2 is unconfirmed; the Tribunal-Safe design replaces it by default per the launch post.

---

## 6. Documented usability problems and research: participation, wallet friction, jargon, mobile

### Takeaway
Low participation is well documented; what causes it is contested. Several practitioners argue tools like Snapshot and Tally already "solved voting UX" and the real bottlenecks are incentives and attention. I found no controlled usability study of any tool here and no published mobile findings for governance apps, so the report should flag that the friendliness case rests on adjacent evidence.

### Cited Findings
- Participation figures: in Decentraland average participation per proposal was 0.79% and the median 0.16%; across 30,000 DAOs analysed 53% were inactive (no proposal in six months); turnout fell as DAO size grew; delegation raises overall voting activity but concentrates power — [Esposito, Tse and Goh 2025](https://www.frontiersin.org/journals/blockchain/articles/10.3389/fbloc.2025.1538227/full) (perspective article reporting others' data)
- An ABR 2025 paper reports average DAO participation of about 6.3% and links it to free-riding — [ABR 2025 paper](https://www.fdsm.fudan.edu.cn/abr2025/ABR_2025_010_full%20paper.pdf) (via search summary)
- Practitioner figures vary widely (under 5% to about 17%); a BlockEden post claims Snapshot has 21,000+ spaces, 10M+ votes, and average turnout 17% (measurement date and method not given) — [BlockEden forum](https://blockeden.xyz/forum/t/tally-powers-10b-in-dao-assets-snapshot-has-21-000-spaces-and-10m-votes-but-average-turnout-is-17-the-tools-are-ready-but-the-voters-arent/540) (low reliability)
- Quorum failure is common: one source reports 48 of 119 proposals that reached a vote failed on quorum alone — [DAO docs aggregate via search](https://docs.minswap.org/governance/proposals-and-snapshot-voting) (the 48-of-119 figure came from a search summary and I did not verify which page it sits on; treat as unconfirmed)
- Open Problems in DAOs (2023 academic paper) says it is an open question whether low participation is due to lack of interest or lack of accessibility — [Open Problems in DAOs, arXiv 2310.19201](https://arxiv.org/pdf/2310.19201)
- A 2026 paper argues digital voting has not been shown to boost turnout, so better tools alone should not be assumed to raise participation — [arXiv 2605.04522](https://arxiv.org/pdf/2605.04522) (via search summary)
- Registration friction: a paper on DAO voter registration finds both anonymous and verified registration sharply reduce the share of token holders able to participate — [arXiv 2302.12125 / related study](https://arxiv.org/pdf/2302.12125) (search summary; the exact paper may differ, verify)
- Gas friction: Compound added offline-signature voting to improve accessibility after gas made voting costly — [arXiv 2302.12125](https://arxiv.org/pdf/2302.12125) (search summary)
- Practitioner argument that Snapshot removes gas cost but not the "cognitive cost of analysis," producing blind voting when many low-impact proposals arrive — [Chainscore and MEXC commentary](https://www.mexc.com/news/70119) (opinion)
- Aragon: "the median token holder has negligible influence and no direct benefit for paying attention"; delegation "creates its own perverse economy"; calldata is "often difficult to interpret" because of inconsistent ABIs — [Aragon blog: Beyond Proposals Pt. I](https://blog.aragon.org/beyond-proposals-pt-i-automation-and-the-art-of-not-governing/)
- Tally's closing letter: governance tooling demand "has not yet found a viable business model"; smaller organisations may be unreachable because Tally "never collected contact information" — [Tally newsletter](https://newsletter.tally.xyz/p/tally-is-shutting-down)
- Safe's own research concedes passing the "walkaway test" only for "tech-savvy users" and that signing means reviewing "raw transaction data" — [Safe Research](https://safefoundation.org/blog/safe-research-the-future-of-self-custody-wallets)
- An opinion piece argues over 90% of Safe deployments hold under $10,000 yet carry the coordination overhead of a $100M DAO treasury (unsourced figure) — [Chainscore: multi-sig over-engineered](https://www.chainscorelabs.com/blog/the-state-of-web3-education-and-onboarding/wallet-security-and-management/why-multi-signature-setups-are-over-engineered-for-most-users) (opinion; low reliability)
- Jargon seen in the tools' own wording: nonce, delegate/delegation, voting strategy, snapshot block, quorum, bond, challenge period, conviction, Keepers, Top Hat, wearer, `delegate_call`, Raw data (sources throughout above).

### Inferences
- Evidence suggests removing wallet/gas friction is necessary but not sufficient. A design that also cuts the number of decisions members face (routine spending under limits, a short "what needs you" list) addresses the attention problem Aragon and Tally both name.
- Because no published usability study of these tools exists in what I found, the product team may need its own testing with ordinary members; the participation numbers above come from token-holder DAOs and may not transfer to small communities with real relationships.

### Gaps
- No controlled usability study, A/B test or published redesign write-up with user-testing results found for Snapshot, Safe, Aragon, Tally, Gardens or Hats.
- No mobile-specific findings found for governance voting. Safe has a mobile app (App Store listing exists) but I found no usability evaluation.
- Not searched in this pass: Metagov, DAOstar and Gitcoin research repositories beyond the arXiv papers returned.
- The "48 of 119" and "90% under $10,000" figures are unverified.

---

## 7. Adoption figures and licences

### Takeaway
Safe is by far the largest by accounts and value; Snapshot's 21,000-space figure is from 2023; Aragon reports about 10,000 DAOs and $35B+ governed (self-reported); Tally has closed; Gardens and Hats are small. All are open source: Safe Wallet GPL-3.0, Snapshot MIT, Aragon OSx AGPL-3.0, Gardens v2 GPL-3.0, Hats protocol AGPL-3.0.

### Cited Findings

Licences (GitHub API, checked 2026-11-28):
- Snapshot UI `snapshot-labs/snapshot`: MIT, 9,067 stars, last pushed 2026-11-11; `snapshot-labs/sx-monorepo` (Snapshot X): MIT, active — [snapshot-labs/snapshot](https://github.com/snapshot-labs/snapshot), [sx-monorepo](https://github.com/snapshot-labs/sx-monorepo)
- Safe{Wallet} `safe-global/safe-wallet-monorepo`: GPL-3.0, active; Safe contracts `safe-smart-account`: LGPL-3.0 — [safe-wallet-monorepo](https://github.com/safe-global/safe-wallet-monorepo), [safe-smart-account](https://github.com/safe-global/safe-smart-account)
- Aragon OSx contracts: AGPL-3.0; Token Voting plugin: AGPL-3.0; the Aragon App repo (`aragon/app`) is active but the GitHub API returned no licence identifier (licence not determined) — [aragon/osx](https://github.com/aragon/osx), [aragon/token-voting-plugin](https://github.com/aragon/token-voting-plugin), [aragon/app](https://github.com/aragon/app)
- Gardens v2: GPL-3.0, active (last push 2026-11-24); Gardens v1: MIT, last push 2024-02 — [1Hive/gardens-v2](https://github.com/1Hive/gardens-v2), [1Hive/gardens](https://github.com/1Hive/gardens)
- Hats protocol contracts: AGPL-3.0 (last push 2024-07); hats-zodiac: LGPL-3.0 — [Hats-Protocol/hats-protocol](https://github.com/Hats-Protocol/hats-protocol), [hats-zodiac](https://github.com/Hats-Protocol/hats-zodiac). The Hats app front-end repo licence was not checked.
- Agora (Tally-era successor front-end): MIT — [voteagora/agora-next](https://github.com/voteagora/agora-next)
- Commons Stack GitHub repos: not located under the names I tried; licence unknown.

Adoption:
- Safe Q2 2026 (as of June 30): over 63 million accounts created (up 20% year over year), $39.35B transfer volume in the quarter, nearly 130M transactions, 2.73M monthly active accounts in June; the report does not give a total value secured — [Safe Ecosystem Foundation Q2 2026 report](https://safefoundation.org/reports/q2-2026)
- Safe Q1 2026: Safe said it secures $35.25B in assets across 61M accounts; a third-party summary reports $27.24B total value in Safe accounts at end of Q2; the two figures may not measure the same thing — [Safe Q1 2026 report](https://safefoundation.org/reports/q1-2026) (via search summary), [capwolf summary](https://capwolf.com/safe-hits-record-q2-activity-with-130m-transactions-and-safenet-beta-milestone/)
- Snapshot: about 21,000 spaces as of August 2023 and about 11,000 in November 2022 (academic paper); a gate.com blog lists 2025 figures of 5,000+ active DAOs, 4,300 monthly proposals and 1.2M total voters with no primary source. I found no official 2025/2026 count — [BlockEden](https://blockeden.xyz/forum/t/tally-powers-10b-in-dao-assets-snapshot-has-21-000-spaces-and-10m-votes-but-average-turnout-is-17-the-tools-are-ready-but-the-voters-arent/540), [arXiv 2211.15993](https://arxiv.org/pdf/2211.15993.pdf), [Gate blog](https://www.gate.com/blog/Snapshot-a-Decentralized-Voting--)
- Aragon: self-reported 10,000+ projects launched and $35B+ governed assets (early 2026); aragon.org/discover listing showed 9,945 DAOs; older figures 3,800 and 7,000 DAOs — [aragon.org/discover](https://aragon.org/discover) and secondary pages via search ([CoinStats](https://coinstats.app/en/news/a0edb17744c9d2916f248bd9caed09c2461d7697e98b0af0977bbe14f4d96d45_XDAO-vs-Aragon-DAO-Which-DAO-Platform-Could-Lead-in-2026/))
- Tally (closed): "hundreds of organizations," over 500 DAOs in press coverage, over $1B processed — [Tally newsletter](https://newsletter.tally.xyz/p/tally-is-shutting-down), [crypto.jobs](https://crypto.jobs/news/tally-governance-platform-winds-down-operations-affecting-major-defi-protocols)
- Hats: only a count of "over 15" ecosystem automations on its docs home and named adopters; no number of trees or hats found — [Hats docs home](https://docs.hatsprotocol.xyz/)
- Gardens v2: no adoption figure found.
- oSnap: Across, ShapeShift, CoW DAO, Gitcoin named adopters — [UMA oSnap](https://uma.xyz/osnap)
- Frontiers 2025: Decentraland participation 0.79% average per proposal — [Esposito et al.](https://www.frontiersin.org/journals/blockchain/articles/10.3389/fbloc.2025.1538227/full)

### Inferences
- GPL/AGPL licences on Safe Wallet and Aragon's contracts mean the interface code is copyleft: reusing code (rather than patterns) in a distribution has licence consequences that need a legal check. Snapshot's MIT front-end is the most permissive.
- The Tally closure and the weak-business-case argument suggest depending on a hosted third-party front-end is a risk; Safe's UI backend and Snapshot's hub are likewise third-party services.

### Gaps
- No primary 2025/2026 figure for Snapshot spaces/votes; no Gardens or Hats usage figures; no licence for the Aragon app front-end, Hats app front-end, or Commons Stack repos.
- Aragon's "$35B governed" is self-reported and not independently verified.

---

## 8. The 2018 Aragon video "The Fight for Freedom" (briefly)

### Takeaway
It is a roughly five-minute cinematic advertisement released in March 2018 that argues, through dystopian imagery and interview lines, that blockchain-based decentralised organisations let people form and test new governance models across borders without relying on states or corporations. I could not obtain a transcript, so this rests on a critical review and episode listings.

### Cited Findings
- Published on YouTube by Aragon in March 2018 (video ID listed as AqjIWmiAidw; dated March 29, 2018 on a Golden wiki entry) — [Steemit post](https://steemd.com/bitcoin/@chaka321/aragon-the-fight-for-freedom), [Golden: Aragon One](https://golden.com/wiki/Aragon_One) (via search summary)
- Description by Nathan Schneider: a five-minute ad in the style of Apple's 1984 spot, with a post-apocalyptic world of half-broken TV sets, solitary figures following beams of light and bees, elites at cocktail parties and secret meetings, and wanderers who meet in a field and walk toward a floating door opening into light; "barely mentions the product" — [HackCurio: "I think there's a revolution happening"](https://hackcur.io/i-think-theres-a-revolution-happening/)
- Lines quoted in that review: Mona El Isa, "I think there's already a revolution happening"; Aragon co-founder Luis Cuende, we can "try out new governance models without the need of people getting killed"; Chris Burniske, "Human activity can be governed on this international basis, without nation states, without corporations" — [HackCurio](https://hackcur.io/i-think-theres-a-revolution-happening/)
- The review frames the pitch as coordination by "economic incentives rather than through top-down control," an extension of Linux and Wikipedia, and criticises it for ignoring risks (feudal and surveillance dystopias) — [HackCurio](https://hackcur.io/i-think-theres-a-revolution-happening/)
- Epicenter episode 236 (May 24, 2018) with Cuende, titled "Aragon: Decentralized Governance and the Fight for Freedom," discusses the same themes (page fetch failed; from search listing) — [Epicenter #236](https://epicenter.tv/episode/236-aragon-decentralized-governance-and-the-fight-for-freedom)

Three-sentence summary (derived from the above): The video presents the present as the first moment when people can try out new ways of governing themselves, without violence, using blockchain-based organisations. It argues that human activity can be coordinated internationally through code and shared incentives rather than through nation states or corporations, framing this as a freedom struggle against closed, top-down power. It is a brand film rather than a product demo, and a critic noted it leaves out the risks of such systems.

### Inferences
- The video is useful as tone evidence, not as a UX reference: the ideological framing (leaving states and corporations) is the opposite of the community-site context, where governance happens inside an existing local group.

### Gaps
- No transcript was found; the quotes are from one critic's article and may be partial. A yt-dlp caption pull of the YouTube video would give the actual transcript.
- Production credits seen on a Vimeo listing (Protagonist Studios, directors David Franciscus and Bernard Myburgh, crew in Cape Town) come from a search summary and were not verified — [Vimeo listing](https://vimeo.com/264579379).
