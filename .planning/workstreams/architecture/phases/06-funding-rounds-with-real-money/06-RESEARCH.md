# Phase 6: Funding rounds with real money - Research

**Lead note 2026-11-24 (fifth lead): superseded passages.** ARCH-13 is now option C (a gift never waits on the fee wallet; a self-paid gift counts the same), so summary point 1, C3 and every "a gift waits" or "or the step waits" line here are superseded; see 06-CONTEXT D-16 and conflict 6 notes. Not re-researched.

**Researched:** 2026-11-24
**Domain:** a real-money quadratic funding round on paper: where it runs, the pool, who gives and receives, the payout as one money decision, and what it waits on (network, legal view, sponsored gifts). Documents only: nothing run, installed, signed or sent.
**Confidence:** MEDIUM. Facts read from files are firm. Every statement about what code *does* is "unverified, code reading" and none is rated HIGH. External facts are `[CITED]` from the primary page named; nothing about a deployed contract was read on a block explorer (explorers refused the fetch).

Tags: `[VERIFIED: path:lines]` = opened with `Read` this session, values quoted beside it. `[printed]` = shown with `sed`, `grep`, `git show` or `python`, not `Read`. `[CITED: url]` = a page read through a summarising fetch. `[ASSUMED]` = not checked. Short names: `CT` = `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib` (HEAD `3df40a37`); `RL` = `git -C /home/dev/hub/gas-sponsor-relayer.git show main:<path>` (main `834f82d`); `QF` = `.planning/research/regen-1124/qf-round-options.md`; `P45` = `/home/dev/orca/workspaces/fresh3-orca/p45-fee-wallet-routes`; `QD` = `~/Code/localnodes/lead-handoff/questions`. The `research-plan` / `research-store` seam was not run: its cache writes land outside the one permitted output path.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions (CONTEXT `<decisions>`, copied verbatim; diffed against the current `06-CONTEXT.md` this session: all 19 decision lines are identical. Only D-01 is stale, see C1)

Path roots: `CT` = pinned contrib in `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib`; `RL` = relayer repo `/home/dev/hub/gas-sponsor-relayer.git` (read with `git show main:<path>`); `QF` = `.planning/research/regen-1124/qf-round-options.md`. Rulings: F28 (11-08, amended 11-24), D17 (11-20), F1 (11-03), F2 (11-11), F5 (11-11), F6 (11-11), F7 (11-11), F11 (11-12), F13 (11-07), F16 (11-04), F24 (11-20), G1 (11-12), X5 (11-12), H4, H14 (11-11); quote each from `.planning/RULINGS-REGISTER.md` (this branch carries hub main's register) with his words from column 3. Every code finding below is unverified (code reading).

### Where it runs and the pool (ROUND-01)
- **D-01 Where:** our own pages and our own matching maths (capital-constrained QF as a specification, not a dependency), under ARCH-02 (not yet answered) working assumption A. An outside public tally (C) is a later add-on; linking out to another platform (B) is not workable today (`QF` §2, §8, §9: role-gated round creation, mainnet only, our members' wallets cannot connect; Grants Stack closed May 2025) and would need members to bring their own coins, which F1 rules out. What changes under B or C is written in the record.
- **D-02 Who runs it:** a community runs a round from the Community Safe (the everyone-group's fund, phase 4 D-01); a group may run one from its own fund (F28 11-08: "A community or group can run"). A group's round funds other groups on the same site, never its own sub-projects (nesting parked, G7).
- **D-03 The pool is an amount set aside inside the fund:** by the opening decision ("up to" amount, D17), not a second fund (one fund per group, `CT/group_treasury/src/Service/GroupTreasuryService.php:89-91`; phase 4 D-01). The site's spend check treats an open round's unpaid pool as unavailable to other decisions (refills included). **Lead decision:** this set-aside is site-enforced only, so no screen says the pool "cannot" be spent otherwise (F20 as narrowed by W21). A dedicated round group with its own fund (provable outside the site) stays a written alternative (F7: he thought both possibilities may be wanted), not designed.
- **D-04 A group leaving with an open round:** (X5): the round closes first, or the leaving group's round ends with its own decision on unpaid matches; a receiving group that leaves keeps gifts already received and loses unpaid match. Record it.
- **D-05 Approvers and the pool ceiling are his (spending, H4):** the lane applies F11's nudge (never a block) to a fund holding a pool, and asks him for a pool ceiling while a fund has one approver (question file, D-17). Until he answers, the record designs no ceiling and no block. **Amended 2026-11-24 (fourth lead; chief msg_4b32f6ef8ed0, questions sorted in `questions/INDEX.md`):** the pool ceiling while a fund has one approver is a lane working assumption (INDEX (b)), not a question: no ceiling designed, F11's nudge (never a block) applies to a fund holding a pool; a ceiling later is a setting.

### Who gives, who receives, defences (ROUND-02)
- **D-06 Givers:** signed-in members on the running community's or group's own list (phase 2 D-03's "may decide" list or membership) with a minimum time as a member; only gifts made through our round page count. Holding a member token is **not** the test (phase 2 D-07, D-16; phase 4 D-16: the community tree's wearers are Group Safes). Uniqueness is per account (one wallet and one email per account, `CT/siwe_login/src/Controller/SiweAuthController.php:57`), not per person: written as a limit, not a guarantee.
- **D-07 Gifts go straight from the giver's wallet to the receiving group's own fund:** the pool pays only the match; the site never holds or routes a gift (F13 "the host never holds money"). A gift is not a payment out of a fund, so it does not pass the one door (ARCH-06).
- **D-08 Recipients:** groups on the same site whose fund we created and read back, never a typed address; taking part is opt-in by the receiving group's own decision. Cannot receive: a group with no fund (it may take part as a page only), a secret or members-only group (taking part would show it exists and its balance, G1), any group on a web3-off site.
- **D-09 Defences:** a cap per giver per round; a cap per project on the match; a conflict rule (a gift to a group where the giver is an organiser or approver does not count toward the match); totals per project published only after close; voiding a gift needs a written reason. Cluster discounting is later, not designed.
- **D-10 What is published:** totals per project and counts are public; per-giver rows go only to the running group's members. Reason: his 11-09 ruling in v4 25.1 (show totals only). Anyone in the running group can recompute the match; outsiders check totals only.
- **D-11 Outside donors:** (a giving project's donors who are not members, phase 2 paper row) do not count toward a member round's match; they can still give to the group's fund directly. The 11-20 donation-communities line "no public donations, no rounds" is superseded for rounds by F28 as amended 11-24.

### Taking part vs running (ROUND-03)
- **D-12 "Takes part":** = a project page plus receiving gifts and match into its own fund (needs web3, a fund, a chosen network). **"Runs"** = the pool, the givers' list and the payout. One paper row per group: co-op house (the co-op takes part; the umbrella community runs), market vendor (takes part; the market community runs), maker space studio (takes part; the space community runs), meetup chapter (takes part; the network community runs), online guild (takes part; may run from its own fund), giving project (takes part; may run, paying other groups), web3-off (project page only; no round runs). The anonymous-fellowship stress case goes to phase 9.

### Payout (ROUND-01)
- **D-13 Two decisions:** an opening decision sets the pool ("up to" amount; moves no money); a result decision approves the published match table and its total (no more than the pool). Reason: collusion found after close can still be stopped before money moves.
- **D-14 One money decision, several linked payments:** the result decision's amount is the table total; one payment per receiving group links to it under the spent total (phase 3 D-08). Payout payments always carry the link, even inside a small-payment allowance (F24). Not one batch: both payment paths move one transfer today (`CT/group_treasury/src/Service/TreasuryPaymentBuilder.php:152-177`; `CT/safe_governance/src/Service/ExecutionPipeline.php:647-651` refuses operation 1; phase 4 D-22 classes a batch as `other`). An all-or-nothing batch is a later option needing a one-door class and an SG release. Before voting, approvers pay each linked payment; after voting, each is its own payment vote (several votes, until the batch option exists). A sponsored payout needs the paying fund registered with the fee service (phase 4 lead decision 7).
- **D-15 The result decision's record holds the hash of the match table:** so D18's one fingerprint per closed decision covers the round; no new anchor kind (phase 5 D-06..D-08).

### What it waits on
- **D-16 Gifts are not fee-sponsored today, and members never pay the fee:** (F1 (11-03); phase 4 D-19 as amended): the relayer sponsors only Safe sends on registered Safes and a few fixed rows, no member transfer (`RL` `src/allowlist.js`, `src/sends/safeExec.js`); the sign-in wallet is never a Safe. So giving waits, with a plain-words line saying what makes it possible. Designed path: the fee wallet submits a gift the member authorises by signature (a new relayer row on the stablecoin's contract; needs the coin to support it on the launch network, spike S8-stablecoin). Card-in (v4 25.1) is the other route. A third dependency beside the network and the legal view. **Amended 2026-11-24 (fourth lead):** the premise "no own-wallet fee path anywhere" is narrowed: the laptop lead (11-24) closed the own-wallet path for group funds only (set-up and sending); a member's personal shared account keeps its own-wallet create and send. Which rule a round gift falls under: a gift leaves the member, not a fund (D-07), so the group-fund closure does not reach it, but that carve-out protects a working feature and a round gift is a new one, so it is "not forbidden", not "permitted". F28 (11-24), his remark that quadratic funding assumes users have already figured out how to add real money to their wallets, is about the money given, not who pays the fee, so it does not override F1 (11-03), his view that paying the fee is a user-experience hurdle members should not have to deal with. Working position: the sponsored gift stays the designed path; a gift from the sign-in wallet waits under F1; no round screen offers paying the fee yourself; a gift a member sends from their personal shared account with its existing send (own fee, `CT/safe_smart_accounts/src/Controller/SafeTransactionController.php:512`, unverified, code reading) is not removed but does not count toward the match. **Decided, not open** (laptop lead via the chief, msg_4b32f6ef8ed0, 11-24): ARCH-13 is not his; closed as option A, a gift waits until its fee can be covered, under F1 (11-03) and F2 (11-11) (`questions/closed/ARCH-13-round-gift-who-pays-the-fee.md`, INDEX (a)).
- **D-17 One owner question file, ARCH-12 (real-money rounds: legal view and pool ceiling):** written by this phase's plans: (a) the legal view on a matching pool (the question's wording and the rulings it cites are withheld from the public copy); (b) a pool ceiling while a fund has one approver. Recommendation: a real-money round waits for that legal view (a matching pool between members and groups is a new money flow); no ceiling until he names one. **Amended 2026-11-24 (fourth lead; chief msg_4b32f6ef8ed0):** ARCH-12 carries only (a), the legal view (a (c) question: legal, and contact with the lawyer); filed by the lead on 11-24 as `questions/ARCH-12-matching-pool-legal-view.md`, and this phase's plans keep it in step with the record (as phase 5 does for ARCH-10 and ARCH-11). (b), the pool ceiling, is a working assumption (see D-05).
- **D-18 Network-neutral:** dollars on screen; coin and network read from the network registry; the first paragraph names F16 (11-04); four checks the owner's network choice must pass: a dollar stablecoin reachable by card; sponsoring for gifts (D-16); the sign-in service supports the network and our contracts (F6); the fee cap counts the L1 data fee on OP-stack networks. The first screen of a round says plainly that it is real money.
- **D-19 Web3-off:** no round runs; taking part is a project page only; nothing about rounds appears, runs or errors (BUILD-GUIDANCE rule 3); round features read "not available on this site".

### Claude's Discretion
- The record's layout of the round lifecycle (open, give, close, publish, decide, pay) and the paper-test table.

### Deferred (CONTEXT `<deferred>`, copied verbatim; CONTEXT lists no out-of-scope ideas: these are the research flags)

- S8-stablecoin per candidate network (Gnosis, Arbitrum One, Base, OP, Ethereum): which dollar stablecoin, native or bridged; signature-authorised transfer (EIP-3009) or permit plus forwarder.
- The sign-in service's own fee sponsoring: who is billed, whether a community can fund it (F2), whether it can sponsor a stablecoin transfer to a Safe.
- Counsel (H14, Q4): (withheld from the public copy: a legal question)
- Capital-constrained QF: the exact definition from the primary papers; rounding in the coin's smallest unit.
- Cluster discounting (later); card-in to a Safe address per network and tying the giver's account to it (v4 25.1).


### Decided since CONTEXT was first written (lane lead and chief, 2026-11-24; not re-opened here). CONTEXT commit `bcbd08d2` (10:13) now carries these in D-05, D-16 and D-17; its D-01 still reads as unanswered (C1). The verbatim copy above matches the current file.
1. **ARCH-13 closed as decided** (chief and laptop lead): option A, a gift waits until its fee can be covered by the community's fee wallet, under F1 (11-03) and F2 (11-11). No round screen offers paying the fee yourself. A member's personal shared account keeps its own existing own-wallet send (the no-own-wallet rule closes the path for group funds only), but such a gift does not count toward a round's match. F28's 11-24 words are about the money given, not the fee. `QD/closed/ARCH-13-round-gift-who-pays-the-fee.md` [printed].
2. **Owner questions only for choices that change direction, architecture or look, or are spending, a public promise, legal, or contact with someone outside.** For phase 6: ARCH-12 is ONE question, the legal view on a matching pool. The pool ceiling while a fund has one approver is **not** a question file: a lane working assumption (no ceiling designed; F11's nudge, never a block, applies to a fund holding a pool). `QD/INDEX.md` agrees [printed]. ARCH-02 now sits in `QD/closed/` as a **working assumption** ("(b)"), option A; it is neither a ruling nor "not yet answered".
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| ROUND-01 | A real-money round (F28): where it runs (ARCH-02), the pool, the payout as one money decision with an amount | Lifecycle, QF rule and example, payout binding (C5, C7), pool set-aside |
| ROUND-02 | Who may give and receive, defence against fake accounts, the legal and network questions (F6, F16) | S8 table, WaaP facts, defences, counsel list, ARCH-12 draft (not yet answered) |
| ROUND-03 | "Takes part" separated from "runs", for the six groups | Paper-test seed, web3-off row |
</phase_requirements>

## Summary

CONTEXT D-01..D-19 stand, with refinements and two new gaps found in code. **New gap 1 (C7):** the decision link bounds only the *total* a decision may spend (phase 3 D-08), not who is paid, so an approver could pay the whole match to one group inside the approved total; the payout needs a row-bound one-door class (`ROUND-PAYOUT-CLASS`). **New gap 2 (C5):** phase 5 D-07 anchors only `localnodes_consensus` records, so D-15's "D18's fingerprint covers the round" holds only when the result decision is a consensus decision; on a voted fund the table hash must sit in the vote's own text. The ARCH statuses also moved (C1-C3), and the question file ARCH-12 (not yet answered) already exists in `QD`, so the plans bring it in step rather than create it.

**S8-stablecoin.** Circle's page lists native USDC on Ethereum, Arbitrum One, Base and OP Mainnet and has no Gnosis row. The v2.2 token source declares `transferWithAuthorization` and `receiveWithAuthorization`, so a member-signed, fee-wallet-submitted gift fits on those four. Gnosis has a native dollar coin (xDAI) and **two** bridged USDC tokens that this research could not tell apart: the Omnibridge reference source has EIP-2612 `permit` and no EIP-3009, while the newer USDC.e follows Circle's Bridged USDC Standard (FiatToken code), which likely has EIP-3009. Which one the community would use, and what each runs, is the first item of spike S8-CARD; a forwarder contract is needed only if no authorisation function exists. The sign-in service's own fee tank (WaaP Gas Tank) does **not** support Gnosis and never sponsors test networks; on the four others it can sponsor a plain USDC transfer if the token contract is allowlisted, funded by a project admin per chain. Base and OP Mainnet wait on the relayer's own cap fix (its Base Sepolia entry is `"sponsoring": false` because the cap ignores the L1 data fee). The network stays his (F16); the record gives the fit table, not a pick.

**Primary recommendation:** write the record from CONTEXT with the corrections below; design the sponsored gift as a new relayer route beside `fund-create`'s separate allowlist (Route R), the WaaP tank as a costed alternative for S8-CARD; fix the QF rule as the integer pairwise rule below with shared vectors; carry counsel's questions as ARCH-12 (not yet answered) and a chief's list (`COUNSEL-LIST`); check the record with `06-checks.sh`.

## Corrections and refinements (read before planning)

| # | CONTEXT says | Found | Effect |
|---|---|---|---|
| C1 | D-01 describes ARCH-02 as awaiting an answer (`bcbd08d2` left D-01 unamended) | `QD/closed/ARCH-02-funding-rounds-where.md`: "Closed 2026-11-24 as a working assumption ((b) in `../INDEX.md`): option A" [printed]; MILESTONE-ASSUMPTIONS ("Questions sorted 2026-11-24") says an unanswered status on ARCH-01, 02, 04, 05 and 07 reads as "closed as a working assumption, 11-24" | The record says "ARCH-02, closed as a working assumption, A". Never "ruled", never awaiting him. V4 checks it. |
| C2 | D-05, D-17: the ceiling and ARCH-12 | CONTEXT now amends both (one legal question; ceiling is a working assumption). `QD/ARCH-12-matching-pool-legal-view.md` exists (10:13) and says "Not yet answered" (the question is not yet answered) [printed] | Plans diff that file against the draft below and keep it in step; they write no second file (V7). |
| C3 | D-16: ARCH-13 | CONTEXT now says "Decided, not open"; the file is in `QD/closed/` | The record writes the decision (option A), with F1 and F2 quoted. |
| C4 | D-16: own fee at `SafeTransactionController.php:512` | `:512` is the refusal text inside `executeSponsored` (`:510`): "The community doesn't cover network fees on this site. Send it from your own wallet." The own-wallet path is the branch where the browser reports `blockchain_tx_hash`, `:396-409`. Phase 4 D-19 already calls `:512` "a conflict to report" | Cite `:396-409` for the path and `:512` as the conflicting text. Both unverified, code reading. |
| C5 | D-15: the table hash in the result decision's record is covered by D18's fingerprint | Phase 5 D-07: only `localnodes_consensus` records are anchored; a vote on the public voting service is not | True only if the result decision is a consensus decision. On a voted fund the hash goes in the proposal text (the voting service's own public record); no anchor. Record both. |
| C6 | D-14: `ExecutionPipeline.php:647-651` "refuses operation 1" | Right place, narrower: `crossChecked()` on the **voted (Reality-module)** path refuses any `operation` other than 0 at `:649`. The approver path is bounded by `toTransaction()` returning one call. The relayer would **allow** a MultiSend delegatecall (`allowlist.js:43` lists `multiSend`, `multiSendCallOnly`) | D-14 stands: the batch is blocked in our pipeline and by the one-door class, not by the relayer. Unverified, code reading. (unverified, code reading) |
| C7 | D-14: one payment per recipient "links to" the result decision | Phase 3 D-08: the link is keyed by payment and checks the **spent total**; "no payment payload on the decision record". Nothing pins recipient or amount to a table row | New one-door class: a payout payment is created by the round module from the stored table, carries a row id, and is refused unless recipient and amount equal an unpaid row of the table whose hash is on the agreed decision. Hand-off `ROUND-PAYOUT-CLASS`. Site-enforced only (F20 as narrowed by W21). On a voted fund each row is its own payment vote (D-14): N recipients means N votes; the opening decision names the maximum recipients. |
| C8 | STACK: "nothing on native USDC or EIP-3009 for Gnosis" | No Circle row; two bridged USDC tokens, one on Circle's bridged standard (likely EIP-3009), unresolved; WaaP tank excludes Gnosis (S8 table) | D-18 check 2 on Gnosis rests on S8-CARD item 1. NC's Gnosis-first lean (PITFALLS Q6) is not ruled out or confirmed. |
| C9 | STACK cites "arXiv 2010.01193 and 1809.06421" as the Buterin-Hitzig-Weyl paper | 2010.01193 is Pasquini, "Quadratic Funding and Matching Funds Requirements" [CITED: arxiv.org/abs/2010.01193]. 1809.06421 v2 is titled "A Flexible Design for Funding Public Goods"; Definition 7 is the capital-constrained rule [printed from the PDF] | Cite 1809.06421 Def. 7 and 5.1-5.2; cite Pasquini only for "pools run out early". |
| C10 | Code lines | All verified, none moved: `GroupTreasuryService.php:89-91`; `TreasuryPaymentBuilder.php:152-177`; `ExecutionPipeline.php:647-651`; yml `tokens:` `:22-25`; `SiweAuthController.php:57` is the constant `CONNECT_ADDRESS_HELD` (one wallet, one account). "One email per account" is not on that line (Drupal core mail uniqueness [ASSUMED]) | Quotes in the next section. (unverified, code reading) |
| C11 | D-06: a member cannot change the linked wallet | `:58`: "Your account already has a wallet connected. Changing it isn't available yet." | Gift check: the recovered signer must equal the account's linked address; a member with a lost wallet cannot give until phase 2's lifecycle exists. |
| C12 | D-16: "a new relayer row on the stablecoin's contract" | Cleaner: not a `STATIC_ROWS` row. `fund-create` keeps `CREATION_SELECTORS` apart from `SELECTORS` so "build() never adds a factory tuple" (`fund-create:src/allowlist.js` diff [printed]). A gift needs the same: its own route and builder | Route R below. (unverified, code reading) |
| C13 | D-14: "a sponsored payout needs the paying fund registered with the fee service" | P45 D-24: a relayer-created fund counts as registered for `safe-exec`. P45 D-07: `fundCreation: true` only on entries flagged `testnet: true` (guard test) [printed, plan reading] | A real-network fund cannot be relayer-created until that guard changes: a dependency for the real-network path, handed to the chief (`GIFT-ROW` note). |
| C14 | Nothing in P45 or relayer main/fund-create sponsors a member transfer | `git grep` for `transferWithAuthorization`, `gift`, `donat` on relayer main and `fund-create`, and `grep -rIl` over P45 plans and relayer `src`: no hit [printed] | D-16 "nothing sponsors a member transfer today" confirmed. |

## Code facts CONTEXT relies on (re-read this session; C4, C6, C10, C11 hold the findings)

All unverified, code reading.
- One fund per group [VERIFIED: `CT/group_treasury/src/Service/GroupTreasuryService.php:89-92`]: `public function addTreasury(GroupInterface $group, SafeAccountInterface $safe_account): void {` `if ($this->hasTreasury($group)) {` `throw new \RuntimeException('Group already has a treasury');` (unverified, code reading)
- One transfer per payment [VERIFIED: `CT/group_treasury/src/Service/TreasuryPaymentBuilder.php:152-178`]: `public function toTransaction(GroupInterface $group, array $values): array {`; returns `['to' => $recipient, 'value' => $raw, 'data' => '0x', 'operation' => 0]` or `'data' => AbiEncoder::callWith(Erc20Selectors::TRANSFER, ['address', 'uint256'], [$recipient, $raw]),` `'operation' => 0,`. The recipient may be any valid address but the fund (`:158`), so D-08's read-back must come from the round module. (unverified, code reading)
- Operation refused on the voted path [VERIFIED: `CT/safe_governance/src/Service/ExecutionPipeline.php:643,649`]: `private function crossChecked(...)`; `if ($tx['operation'] !== 0 || RealityModuleCodec::txHash($network->getChainId(), $module, $tx) !== $stored) {`. (unverified, code reading)
- Registry token list [VERIFIED: `html/modules/custom/localnodes_platform/modules/localnodes_web3/config/install/safe_smart_accounts.network.ethereum_sepolia.yml:22-25`]: `tokens:` `address: '0x1c7D4B196Cb0C7B01d743Fbc6116a902379C7238'` `label: USDC`. No decimals, authorisation flag or coin domain (`COIN-REGISTRY`). The address is Circle's Ethereum Sepolia USDC [CITED: developers.circle.com/stablecoins/usdc-contract-addresses].
- One wallet per account [VERIFIED: `CT/siwe_login/src/Controller/SiweAuthController.php:57-58`]: `CONNECT_ADDRESS_HELD = 'This wallet is already connected to another account.'`; `CONNECT_ACCOUNT_HAS_WALLET = "Your account already has a wallet connected. Changing it isn't available yet."`
- Own-wallet path [VERIFIED: `CT/safe_smart_accounts/src/Controller/SafeTransactionController.php:396-405,512`]: `if (is_array($data) && ($data['sponsored'] ?? NULL) === TRUE) {` ... `Missing required field: blockchain_tx_hash`; text at `:512`. (unverified, code reading)
- Relayer [printed]: `RL src/allowlist.js:50-54` `STATIC_ROWS` = `reality`, `ensRegistrar`, `ensPaymentToken` (`approve`, `mint`; open-mint MockUSDC); `:43` `DELEGATECALL_TARGET_KEYS` = `['multiSend', 'multiSendCallOnly', 'createCall', 'signMessageLib']`. `RL src/sends/safeExec.js:78-81`: `if (tx.gasPrice !== 0n || tx.gasToken !== zeroAddress || tx.refundReceiver !== zeroAddress) return refuse('refund_fields_must_be_zero');`, then `isRegistered(db, tx.chainId, tx.safe)`, then `allowlist.check(tx.chainId, tx.safe, SELECTORS.execTransaction, tx.operation, tx.to)`: the target is the registered Safe, never a coin. `RL src/cap.js:24-25`: `DEFAULT_CAP_DAY_WEI = 50_000_000_000_000_000n`, `DEFAULT_CAP_MONTH_WEI = 500_000_000_000_000_000n`, one pair for all sends. `RL config/networks.json`: Base Sepolia carries `"sponsoring": false` (an OP-stack send "also pays an L1 data fee and an operator fee, which the spend cap does not count yet"). (unverified, code reading)

## Architectural Responsibility Map

| Capability | Primary tier | Secondary | Rationale |
|---|---|---|---|
| Round entity, gift ledger, match table, publication | API / Backend (`localnodes_web3` side, web3 only) | Database | The server decides who counts; the browser only asks a wallet to sign |
| Gift signing | Browser (sign-in wallet) | API (typed data built server-side) | The member's key signs; the site never holds money (F13) |
| Gift submission and fee | Fee service (relayer) | Chain | F1, F2: the community's fee wallet pays, under caps |
| Pool set-aside, payout binding | API (spend check, one-door class) | Fund (Safe) | Site-enforced only (D-03, F20/W21) |
| Match payment | Chain via the vote machinery or approvers | API | ARCH-06 ruled: one door |
| Public totals | Frontend server (render array) | Database | Per-giver rows reach only the running group (D-10) |
| Web3-off | Database / project page | n/a | Nothing runs (D-19) |

## Standard Stack

No package is installed or added. Maths uses `brick/math` 0.17.2, already in the lock [printed: `composer.lock`: `brick/math 0.17.2 2026-05-25T20:34:43+00:00`]; PHP `^8.3` [printed: `composer.json:10`]. Relayer side uses `viem` already in its lock. **Package Legitimacy Audit:** none required (nothing new); the `package-legitimacy` seam was not run (it needs network calls). Do not add a QF library, an Octant or Allo SDK, or a MACI dependency (D-01: specification, not dependency; his MACI and clr.fund interest is his interest, not a rule, conflict 9).

## Architecture Patterns

```
running group or community opens a round (OPENING decision: "up to" pool, caps, dates, max recipients; moves no money)
   |  site spend check: unpaid pool unavailable to other decisions (site-enforced; no screen says "cannot")
   v
receiving groups opt in by their own decision (fund read back, never typed)  --> round page lists them
   v
member gives:  site builds the typed gift (to = the group's fund read back; value; short window; nonce = hash of round + gift ids)
   |-- sign-in wallet signs --> Route R: fee service verifies, simulates, submits (fee wallet pays)   [waits until it can: ARCH-13 closed]
   |                       `-> Route W (alternative): wallet sends a plain transfer; WaaP tank pays      [S8-CARD decides]
   v
site counts a gift only from the confirmed receipt (Transfer from=giver, to=group fund, our round's nonce); never from the browser's word
   v  close (time)
caps, exclusions, voids applied -> integer rule -> table (rows, rule id, alpha as a fraction, input hash) -> table hash   [published: totals and counts; rows to the running group]
   v
RESULT decision approves the table and its total (<= pool). Consensus: D18 fingerprint covers the hash. Vote: hash in the proposal text (C5)
   v
one payout payment per row, created from the stored table, row-bound class (C7); each its own payment vote on a voted fund
   v
settle: unpaid remainder and rounding dust stay in the fund; the set-aside releases by itself (nothing left the fund)
```

**Components (names are placeholders for build lanes):** `localnodes_funding` (web3 only: round, entry, gift, table entities; calculator; pages) [ARCHITECTURE §8]; relayer route `POST /send/gift` and builder `buildGift` beside `buildCreation`; registry fields for the coin; the round-payout one-door class in `DirectPaymentRule`'s plug-in interface (`PaymentDecisionCheckInterface`, phase 3 D-08).

**Naming clash:** p253's `RoundLifecycle` and "round" in consensus mean a round of answers, not a funding round (phase 3 D-13). The record says "funding round" every time.

### Anti-patterns
- Counting a gift because the browser says it was sent. Count only confirmed receipts.
- Accepting a typed recipient. The fund comes from the read-back.
- Letting the fee wallet "route" a gift: it submits what the member signed, to the address the member signed, and receives nothing (withheld from the public copy: a legal question).
- A "refund" word for a voided gift. Voiding removes it from the match only; the money is already in the receiving group's fund (pitfall below).

## Don't Hand-Roll

| Problem | Don't build | Use instead | Why |
|---|---|---|---|
| Signature-authorised transfer | A forwarder or paymaster contract | The coin's own `transferWithAuthorization` (EIP-3009) | No contract to audit; the signature binds `to` and `value` |
| Typed-data hashing and recovery | A hand-written hasher | viem in the relayer (already there), the phase 5 digest-taking verifier in PHP | Shared vectors; phase 5 D-02 |
| Quadratic maths | Floats, `bcmath` strings, a library | The integer rule below, `brick/math` `BigInteger::sqrt()`, shared vectors | Two implementations must agree to the unit (`QF-VECTORS`) |
| Anchoring the table | A new anchor kind | The result decision's record (consensus) or its text (vote) | Phase 5 D-06..D-08 |
| Outside round tools | A link-out or bridge page | Nothing | `QF` §2, §8: role-gated, mainnet, no WaaP |

## S8-stablecoin: the five candidate networks

Question per D-18: (1) a dollar stablecoin reachable by card, (2) a way to sponsor gifts, (3) the sign-in service supports the network and our contracts (F6), (4) the fee cap counts the L1 data fee. Check (1) was **not researched** (card-in providers per network belong to v4 25.1's provider choice, `V4-251-FEE`).

| Network | Dollar coin | Native or bridged | EIP-3009 | Permit | WaaP wallet (F6) | WaaP Gas Tank | Relayer today |
|---|---|---|---|---|---|---|---|
| Ethereum (1) | USDC `0xA0b86991c6218b36c1d19D4a2e9Eb0cE3606eB48` | Native (Circle) | Yes in the v2.2 source | Yes | Listed | Supported | No mainnet entry (F16); gas cost not measured |
| Arbitrum One (42161) | USDC `0xaf88d065e77c8cC2239327C5EDb3A432268e5831` | Native | Same source | Yes | Listed | Supported | No entry; whether `gasUsed` includes the L1 part is unclear (docs: receipts carry `gasUsedForL1`): read a real receipt (S5, S8-CARD) |
| Base (8453) | USDC `0x833589fCD6eDb6E08f4c7C32D4f71b54bdA02913` | Native | Same | Yes | Listed | Supported | Waits: OP-stack L1 data fee not in the cap (`sponsoring:false`) |
| OP Mainnet (10) | USDC `0x0b2C639c533813f4Aa9D7837CAf62653d097Ff85` | Native | Same | Yes | Listed as "Optimism (10)" | Supported | Waits, as Base |
| Gnosis (100) | xDAI (the native gas coin) and **two** bridged USDC tokens, unresolved: `0xDDAfbb505ad214D7b80b1f830fcCc89B60fb7A83` (Omnibridge, per a docs search summary) and USDC.e `0x2a22f9c3b484c3629090FeED35F17Ff8F88f76F0` (a governance post links it and describes the new bridged token as following Circle's Bridged USDC Standard) | Bridged both; no Circle row | Unresolved: the Circle standard is "based on the same audited USDC smart contract" (FiatToken), so likely yes on `0x2a22…`; the Omnibridge reference source has none | `0xDDAf…` if it is the Omnibridge source: EIP-2612 yes | Listed | **Not supported** (non-ETH native coin) | No entry; no L1 data fee [ASSUMED] |

Sources: Circle address page for the four rows; Gnosis absent from it [CITED: developers.circle.com/stablecoins/usdc-contract-addresses; absence in a summarised page, so "Circle issues nothing on Gnosis" is ASSUMED]. Token functions [CITED: github.com/circlefin/stablecoin-evm `FiatTokenV2_2.sol`]: `transferWithAuthorization(address from, address to, uint256 value, uint256 validAfter, uint256 validBefore, bytes32 nonce, bytes memory signature)`, `receiveWithAuthorization` (same parameters), `permit(address owner, address spender, uint256 value, uint256 deadline, bytes memory signature)` and a v,r,s overload; both authorisation functions carry `notBlacklisted(from) notBlacklisted(to)`. Which version each proxy runs was not read; older v2 and v2.1 expose the v,r,s form. Selectors (viem) [printed]: `0xcf092995` bytes form, `0xe3ee160e` v,r,s form, `0xef55bec6` `receiveWithAuthorization`, `0xd505accf` `permit`, `0xe94a0102` `authorizationState`. The coin reverts on high-s: `revert("ECRecover: invalid signature 's' value");` [CITED: `contracts/util/ECRecover.sol`], so phase 5's S1 risk also decides gifts. Gnosis: `PermittableToken` has an EIP-2612 `permit` and no EIP-3009 [CITED: github.com/omni/tokenbridge-contracts `PermittableToken.sol`]; which deployed token is which, and what code each runs, was not read (explorers refused the fetch): **S8-CARD item 1**. Circle's page says, in substance, that the bridge team controls the contract until ownership moves to Circle, and Circle may take it but need not [CITED: circle.com/en/bridged-usdc, paraphrase]; (withheld from the public copy: a legal question). WaaP lists Ethereum (1), Optimism (10), Gnosis (100), Base (8453), Arbitrum One (42161) [CITED: docs.waap.human.tech/networks/evm].

**Conclusion (no network pick; F16 is his):** Ethereum and Arbitrum One meet checks 2 and 3 on paper; Base and OP Mainnet meet 2 and 3 and wait on check 4 (the relayer's own cap fix, "Phase 30" in its networks note); Gnosis meets 3, and check 2 depends on item 1: if the Circle-standard USDC.e has EIP-3009, Route R works there and its cheap native coin helps; if only EIP-2612 `permit` exists, a gift needs a forwarder (a new contract to audit; `permit` binds spender and value but not the destination, so a fee wallet used as spender could be steered, and no forwarder-free permit design is recommended). Other coins (USDT, USDT0, DAI, PYUSD) were not researched; USDC is the coin the registry already names.

### Sign-in service's own fee sponsoring (WaaP Gas Tank) [CITED: docs.waap.human.tech/for-apps/gastank]
- **Who is billed:** the app developer's project funds a sponsor gas tank; the project admin funds it from the Gas Tank Console, one balance per asset per chain; ETH only 90% spendable, each sponsored transaction "deducts its gas cost ÷ 0.9". No other fee is stated.
- **Which chains:** Ethereum, Optimism, Base, Arbitrum, zkSync, Shape, World Chain, Linea, Scroll. chains with non-ETH native tokens, such as Polygon, Gnosis, Avalanche and Celo, are not supported; "Testnet transactions are never sponsored."
- **What it can sponsor:** a transaction is sponsored "only when the requesting origin and every target extracted from the transaction match"; on EVM the target is the top-level `to`; calldata is not checked, so allowlisting the USDC contract allows any call to it from that origin (a plain `USDC.transfer(recipient, amount)` is named as the example). It pays gas only.
- **Typed-data signatures:** not addressed: the tank is described for transactions only. The signing guide lists `eth_signTypedData_v4` as supported [CITED: docs.wallet.human.tech/guides/sign, via search].
- **Can a community fund it (F2)?** Not stated. The console is entered "with your WaaP wallet"; whether one project may carry many sites' origins or each community needs its own project is **not found**. A project and its deposit are credentials and money, his (H4).
- **Consequence:** Route W adds a second fee pot per chain (a tank beside the fee wallet), outside our caps and monitoring, unusable on test networks and on Gnosis. It is an alternative for S8-CARD, not the designed path.

### Route R: what a new relayer row must allow (unverified, code reading)
A separate route `POST /send/gift` and builder `buildGift(networks)` beside `buildCreation`, never inside `build()` (C12). The body carries fields only (`chainId`, `from`, `to`, `value`, `validAfter`, `validBefore`, `nonce`, `signature`), never calldata, target or selector. `config/networks.json` gains a per-chain `giftCoin` (address, decimals, EIP-712 name and version) and a flag defaulting off, mirroring `fundCreation`. Before anything is sent: chain sponsored (`chainIsSponsored`); `to` is a fund of the bound site (registered group Safe, or a created slot, P45 D-24); `value` at most a configured per-gift maximum; `validBefore` within a short window; `from` is not `to` and not the fee wallet; the relayer recovers the typed-data signer itself and refuses a mismatch and a high-s value before it estimates gas; `authorizationState(from, nonce)` is false; `eth_call` simulation; `cap.reserve`; dedupe key `gift:<chain>:<from>:<nonce>` like safe-exec's nonce key. A third party may submit the same authorisation first (it is public once broadcast): the relayer treats a used nonce whose `Transfer` matches as success, so a front-run never fails a gift. The shared day and month cap (`cap.js`, one pair in wei for every send) must not let a burst of gifts at a round's close starve approvers' payments: add a gift ledger kind with its own count limits per site and per giver (the creation route's `perSitePerDay` is the precedent, P45 D-05/D-06). Gas for the authorisation call versus a plain transfer: not measured (S8-CARD). Event names (`Transfer`, `AuthorizationUsed`) [ASSUMED from EIP-3009].

**Blind signing money.** A gift is a signature that moves value, and the wallet prompt shows hex addresses (phase 5 C9). A hostile site could ask for a transfer to another address; relayer checks do not protect the member from a site that is itself hostile. Controls: the site shows the group name and dollar amount beside the prompt; the wallet's own prompt shows `to` and `value` (S8-CARD records what the sign-in modal shows); a short `validBefore`. Name this in "How this works".

## Capital-constrained quadratic funding: the rule to specify

**Primary definition** [printed from the arXiv 1809.06421v2 PDF, section 5.1, Definition 7]: F^p = Φ^CQF(c) = α(Σ_i √c_i^p)² + (1 − α)Σ_i c_i^p, and "for any budget B, α may be adjusted to ensure the budget is not exceeded". With C = Σc this equals C + α((Σ√c)² − C), the form Octant's ProperQF documents (`QF` finding 1; Octant's page itself refused the fetch, so that form is `QF`'s reading). The match is therefore the *subsidy* α·U with U = (Σ√c)² − C; α is not defined in the paper beyond "adjusted to exhaust the budget" (STACK's "α definition U" is resolved as follows). **Pairwise form** [CITED: ethresear.ch/t/5553, Buterin, 4 June 2019]: the per-pair subsidy is k_ij · 2√c_i√c_j with k_ij = 1 for uncoordinated pairs; the bounded variant uses k_ij = M/(M+T) and "a clear bound (k·(k−1)·M) on the amount that the system loses to unexpected coordination between k agents".

**Our rule (rule id `qf-int-pairwise-v1`; lane specification, not from the papers).** Amounts are whole smallest units (USDC: 6 decimals, a micro-dollar). For each receiving group p with counted gifts c_i (after per-giver cap, conflict rule, voids):
1. `U_p = Σ_{i<j} 2·isqrt(c_i·c_j)` (integer square root, floor per pair). Equals (Σ√c)² − Σc up to under 2 units per pair; defined by this rule digit for digit.
2. Per-project cap: `U'_p = min(U_p, cap)`.
3. Scaling: if `ΣU' ≤ pool`, `match_p = U'_p` (α = 1, leftover stays in the fund); else `match_p = floor(U'_p × pool / ΣU')`, α = pool/ΣU' kept as a fraction, never a float.
4. Publication rounding: each `match_p` rounds **down to a whole cent** (multiples of 10 000 units).
5. **The table total never exceeds the pool**, because every step only floors and `Σ floor(x_p·pool/ΣU') ≤ pool`. Dust (pool minus total, under one unit per recipient plus the cent rounding) and any unmatched pool **stay in the fund**; nothing is redistributed. The result decision's amount is `Σ match_p`.
Why pairwise: it is the exact-integer form, O(n²) per project (a few hundred givers is tens of thousands of pairs), and the later bounded or cluster variants change only k_ij. Shared vectors for PHP and one independent script are hand-off `QF-VECTORS`; they must include a project with one giver (U = 0), equal gifts, non-square products and a cap.

**Worked examples** (computed in the scratchpad with Python `math.isqrt`; the same figures are the `QFEX` comments checked by V12). Gifts in micro-dollars; A = four $25 gifts, B = one $100 gift, C = $10, $10, $10, $7.130001, $2.999999.
- Pool $200: U_A = $300, U_B = $0, U_C = $152.776804, ΣU = $452.776804 > pool, α = 200/452.776804 ≈ 0.44; match A $132.51, B $0, C $67.48 (total $199.99; dust $0.01).
- Pool $1 000: α = 1; match A $300, C $152.77 (total $452.77; $547.23 unmatched stays in the fund).
- Pool $200, per-project cap $150: U' = $150 and $150, α = 2/3; each $100 (total $200).
Four $25 givers earn A more than one $100 giver (B gets nothing): the property to show members, in dollars, without the word "quadratic".

<!-- QFEX pool=200000000 pA=25000000,25000000,25000000,25000000 pB=100000000 pC=10000000,10000000,10000000,7130001,2999999 mA=132510000 mB=0 mC=67480000 total=199990000 -->
<!-- QFEX pool=1000000000 pA=25000000,25000000,25000000,25000000 pB=100000000 pC=10000000,10000000,10000000,7130001,2999999 mA=300000000 mB=0 mC=152770000 total=452770000 -->
<!-- QFEX pool=200000000 cap=150000000 pA=25000000,25000000,25000000,25000000 pB=100000000 pC=10000000,10000000,10000000,7130001,2999999 mA=100000000 mB=0 mC=100000000 total=200000000 -->

**What the table hash covers:** rule id, coin and decimals, round id, the counted-gift list (gift id, giver account id, group, units), caps and α as a fraction, and each row. Rows sort by group id. The hash goes where C5 says.

## Defences (D-06, D-09) and what they do not do

| Defence | Stops | Does not stop |
|---|---|---|
| One wallet per account (`CONNECT_ADDRESS_HELD`) and the signer must equal the linked address | One wallet answering for two accounts; a gift signed by an unlinked key | One person with several emails, several accounts, several wallets; a wallet funded by one source |
| List or membership plus minimum time as a member | A fresh account made after the round was announced | A patient person; an organiser who adds friends (D-09 conflict rule covers the receiving group only) |
| Cap per giver | One large gift swaying the table | Many accounts, each at the cap |
| **Cap per project on the match** | Any single group taking more than the cap, whatever the number of fake accounts: the site-wide bound on what sybil accounts can take is `cap` per project (and α scales it down) | Fake accounts spread over many projects they control |
| Conflict rule (giver is organiser or approver of the receiving group) | Self-dealing by the people who run the group | Friends, relatives, reciprocal trades |
| Totals published only after close | Gaming in flight | Collusion agreed beforehand |
| Void with a written reason | A found fraud before money moves (D-13) | Anything found after payout |
| Cluster discounting (later, not designed) | Funding-source and reciprocal clusters; on-chain gifts make a common funding source readable | Needs data and a rule he has not seen |

Paper figure that sets the stakes: with α < 1 a fraud needs more than 1/α fake identities to profit, and a colluding group of that size can take "no limit (other than the budget)" [printed: arXiv 1809.06421v2, 5.2]; the paper's first answer to fraud is "an effective system of identity verification", which per-account uniqueness is not. So D-06 is written as a limit, and the opening decision publishes α and the project cap beside the table. Pasquini finds small scattered gifts exhaust a pool early and reciprocal backing in real rounds [CITED: arxiv.org/abs/2010.01193].

## Counsel's questions (H14, Q4): named, no legal conclusions

The lane does not decide any of these. List for `COUNSEL-LIST` and for the "How this works" paragraph of ARCH-12 (not yet answered): (withheld from the public copy: a legal question) `[ASSUMED]` as a list; counsel confirms the list.

## Pitfalls Q1-Q8 settled on paper, and others found

| Pitfall | Settled by |
|---|---|
| Q1 sybil; Q2 collusion | D-06 limit; project cap; published α; conflict rule; totals after close; per-giver rows to the running group only (conflict 7); cluster discounting later; no outside score |
| Q3 custody | D-03 set-aside (site-enforced); no ceiling designed; F11 nudge; temporary owners of the Community Safe are phase 4's ladder; PITFALLS' "two independent signers" gate is not adopted |
| Q4 legal | ARCH-12 (not yet answered) and `COUNSEL-LIST`; D-07, the host never holds money |
| Q5 payout | integer rule; table hash; row-bound class (C7); idempotency per payment, not per batch; a second script re-computes before the result decision |
| Q6 network | S8 table; the four checks; first paragraph names F16 |
| Q7 practice confusion; Q8 outside tools | none designed, first screen says real money (V5); D-01, `QF` §2, §8 |
| A voided gift read as refunded | the money is already with the receiving group; wording line 3; the void screen says so |
| Counting from the browser | count confirmed receipts only |
| Hash covers nothing when the result is a vote | C5: state the method on the result decision |
| N recipients, N votes | maximum recipients in the opening decision (C7) |
| Issuer freeze stalls a payout | pay each row separately; a frozen row stays unpaid, the others proceed |
| Rounding drift between PHP and the check script | integer rule, `QF-VECTORS`, V12 |
| α hidden | a fraud profits above 1/α fake identities: publish α and the cap |
| Wallet cannot be changed (C11) | gift blocked with a plain line until phase 2's lifecycle |

## ARCH-12 draft (not yet answered; research input: the file already exists, plans diff against this and keep it in step)

Format of `QD/ARCH-10-public-decision-shows-who-confirmed.md`: one-paragraph lead-in, then `## The plain fact`, `## What you already said`, `## Options`, `## Recommendation`, and a closing "How this works (for technical readers)" line. The existing file is close to this draft; differences to settle: it should say plainly who gives the legal view and that the pool ceiling, the network, the fee and ARCH-13 (closed) are not asked.

> **ARCH-12 (not yet answered): Before a real-money funding round runs, do we wait for the lawyer's view on the matching pool?**
> From the architecture lane, 2026-11-24. One decision. It is legal and means contact with someone outside, so it is yours. Not yet answered; nothing waits on it.
> **The plain fact.** In a round, a community or group sets money aside as a matching pool. Members give small gifts straight to the groups they back. When the round closes, the pool is shared out by a published rule, so a group backed by many people gets more than one backed by a few large gifts. The site never holds anyone's money. The match is paid from the running group's own fund by one decision that states an amount. This is a new kind of money movement: a promised pool, paid to other groups by a formula.
> **What you already said.** (Two earlier rulings on legal work and stance, F5 and H14, are withheld from the public copy.) 2026-11-24 (register F28): this would be real money, not practice money.
> **Options.** A (lane's recommendation): a round waits for the lawyer's read on matching pools (withheld from the public copy: a legal question). No real-money round opens before that read. B: (withheld from the public copy: legal work).
> **Recommendation.** A. (withheld from the public copy: legal work); rounds also wait for the network choice and for gifts whose fee the community can cover.
> *How this works (for technical readers):* the pool is an amount set aside inside the running group's own Safe by an opening decision; gifts are stablecoin transfers from members to receiving groups' Safes; the match is one decision whose amount is the published table's total, paid as one linked payment per receiving group.

## Conflicts 1-14 in CONTEXT `<specifics>`

| # | Verdict |
|---|---|
| 1 | Confirmed. `QF:41` (row "Our own QF (baseline)": "Sponsored by us on mainnet; on testnet we hand out test ETH") reads against F2; ARCHITECTURE §8 already says not adopted. |
| 2 | Confirmed. `QF` §9 "Sybil control ... comes free, because voters are already known members (one WaaP wallet per verified account)", and STACK. D-06 and Defences state the limit. |
| 3 | Confirmed, with precision (C6, C7): `QF` §9, ARCHITECTURE §8 "payout = Community Safe batch", STACK "one Safe MultiSend batch", FEATURES 4.9 "one batch payout". |
| 4 | Confirmed: todo 11-08 "members who hold the member hat"; PITFALLS Q1; ARCHITECTURE §8. D-06 replaces it. |
| 5 | Softened: ARCHITECTURE §8 already marks the mechanism "[U]"; only its data-flow line reads as existing. The relayer has no such row (C14). |
| 6 | Confirmed: v4 25.1 criterion 6 ("a member with an existing wallet and USDC chips in directly from it"), fee payer unstated. `V4-251-FEE`: that path's fee must be sponsored or the step waits. |
| 7 | Confirmed: PITFALLS Q2 "public donor-to-project totals after close", Q5 "a published input snapshot" against v4 25.1 criterion 8 (Tom, 2026-11-09, show totals only, a per-group setting, source v4 ROADMAP not the register) and G1. Gifts are plain on-chain transfers, so giver address and amount stay readable on the chain whatever the site shows: the show-totals-only setting is a display rule and "How this works" says so (private contributions are v4 25.2). |
| 8 | Confirmed: `todos/TODO-SORT-1112.md:35` ("anything redeemable for dollars waits on counsel"), `research/SUMMARY.md:44`. The legal question is ARCH-12 (not yet answered). |
| 9 | Confirmed: `QF` §8 clr.fund "dormant", MACI "archived". His interest, not a rule. |
| 10 | Confirmed: todo 11-08 "a normal passed vote (the Snapshot → Reality path)"; ARCH-06 (11-24) changes it. |
| 11 | Confirmed; source `~/Code/localnodes/lead-handoff/DONATION-COMMUNITIES-1120.md:9` ("we take no public donations, have no rounds and do no verification"; FEATURES `:114`: "a boundary to state, not a promise to keep forever"). Superseded for rounds by F28 amended. |
| 12 | Confirmed: FEATURES 5.2 "Funding round: runs one": "SWITCH [site level, for the umbrella]", "SWITCH [site]", "SWITCH at market [site]". D-02 widens to "a community or group" (F28). |
| 13 | Confirmed: PITFALLS Q3 "at least two independent signers" and "question file, not a lead decision"; both superseded (decided since, above). |
| 14 | Confirmed: `04-RESEARCH.md:159` row "S8 | MultiSend: a failed inner call reverts the whole batch". Write "S8-stablecoin"; "S8-CARD" is the build lanes' spike card. |

## Research lines this phase corrects (for the record's `## Corrections to earlier research`; the files are not edited)

- **ARCHITECTURE §8:** "payout = Community Safe batch via the spend door" and "MultiSend codec for batch payout ... reuse" (D-14, C6); "member-hat holders only" (D-06); "pool funded in the Community Safe (or a group fund)" as a separate pool (D-03: a set-aside); "result decision (consensus or vote)" with no anchoring caveat (C5); "Contributions are on-chain and public by nature, which sits against G1/G2" (D-10: totals only on the site, detail stays on the chain, said plainly); "sponsoring a member-signed transfer is [U]" (now: Route R and Route W, S8 table).
- **STACK Area 6 and S8:** the BHW arXiv ids (C9); "α definition U" (resolved); "one Safe MultiSend batch"; "Sybil control is free"; "I found nothing on native USDC or EIP-3009 for Gnosis" (C8); WaaP tank row: add "Gnosis not supported".
- **FEATURES 4.9:** "one batch payout"; "sybil control comes from known members"; table-stakes "a link to the outside round" (D-01: B is not workable).
- **PITFALLS:** Q1 member-hat holders; Q2 "public donor-to-project totals"; Q3 "two independent signers" gate and "question file" for the ceiling; Q5 "idempotency key on the batch" (per payment); Q6 add the WaaP and Gnosis facts.

## Paper-test seed (the record writes the full table; labels `| co-op house |` ... `| web3-off |` are fixed for V2)

| Group | Takes part | Runs | Who gives | Notes and gaps |
|---|---|---|---|---|
| co-op house | yes, opt-in by the co-op's decision | no: the umbrella community runs | members of the umbrella list | a private house must not show its fund or balance (G1, D-08): it takes part as a page only unless it is not secret; gap: house members may be on the list of the umbrella without the house wanting a round |
| market vendor | yes | no: the market community runs | the market's members | a vendor with no fund takes part as a page only |
| maker space studio | yes | no: the space community runs | the space's members | a studio's fund exists only if set up |
| meetup chapter | yes | no: the network community runs | the network's members | chapters on many sites do not cross sites (same-site only) |
| online guild | yes | yes, may run from its own fund | guild members | a vote-run fund pays each row by its own vote (C7) |
| giving project | yes (the point) | yes, may pay other groups | its own members; donors who are not members give to the fund directly (D-11), uncounted | waits for a legal check (the ARCH-12 question, not yet answered) |
| web3-off | project page only | nothing runs, nothing errors | nobody | "Funding rounds are not available on this site." |

Anonymous fellowship (Tradition 7 "off by choice", FEATURES 5.3): phase 9.

## Register quotes (column 3 = the owner's words, paraphrased here; dates from column 4, first date shown; pasted from `.planning/RULINGS-REGISTER.md`, commit `ec8be86b`)

| ID (date) | Words (column 3, paraphrased) or ruling cell where column 3 holds none |
|---|---|
| F28 (11-08) | (his idea, 11-08) |
| F28 (11-24) | he said quadratic funding assumes users have already figured out how to add real money to their wallets, and that this would be a real-money thing, not a practice-money one |
| D17 (11-20) | probably yes; he sees an open-ended spending permission as risky |
| F1 (11-03) | a user-experience hurdle that members should not have to deal with |
| F2 (11-11) | the community pays; the host cannot afford to sponsor communities |
| F5 (11-11) | (withheld from the public copy) |
| F6 (11-11) | the choice is bound to whatever networks Safe supports and, probably more important and more limiting, the networks WaaP supports |
| F7 (11-11) | he thought both possibilities may be wanted |
| F11 (11-12) | he agreed |
| F13 (11-07) | column 3 is "(adopted the "birthday party" north star)": no words of his. Ruling: "No member screen shows a wallet, seed phrase, gas, network or token name; amounts in dollars; the host never holds money" |
| F16 (11-04) | column 3 is "(his rule)". Ruling: "Network-agnostic; Sepolia for testing only; no mainnet registry entries until he picks the launch network." |
| F20 (11-20) | a lead's rule, not his words: "nothing a visitor reads may say or imply that money can only move by a vote (or only when approvers sign) until the on-chain guard exists"; narrowed by W21 (11-24) to literal guarantees |
| F24 (11-20) | amendment, his words paraphrased: he wondered whether cookie jar features should be enabled through configuration and off by default to keep things simple; to the recommendation: he agreed |
| G1 (11-12) | narrow the roles so the site does not have to say who else can read; members should feel free to talk without feeling that someone can snoop |
| W21 (11-24) | option A is fine; he found the point too pedantic |
| X5 (11-12) | a group's Safe is onchain so it can take that; he asked whether migrating to other networks or communities could be supported, and was enthusiastic about panarchy |
| H4 (11-13) | he asked not to be made the bottleneck |
| H14 (11-11) | column 3 is "(strategic review decision 4)". Ruling: (withheld from the public copy: legal work) |
| D18 (11-24) | he had understood the public record to mean an onchain, transparent, reviewable record |

Also quoted, not in the register: v4 `ROADMAP.md` 25.1 criterion 8 (Tom, 2026-11-09): a per-group setting to show totals only.

## Member wording drafts (for the record's WORDING regions; no chain words outside HOW; none offers paying a fee yourself)

<!-- WORDING:begin member -->
This round uses real money. A gift goes straight from you to the group you choose, and the site does not hold it.
<!-- HOW:begin -->
How this works: gifts are dollar-coin transfers on the network this site uses (USDC, EIP-3009 authorisation signed by your sign-in wallet and submitted by the community's fee wallet). The chain shows the giver's address and the amount.
<!-- HOW:end -->
<!-- WORDING:end -->

<!-- WORDING:begin member -->
Giving opens once this community can cover the small fee for each gift. Until then nothing is asked of you.
<!-- WORDING:end -->

<!-- WORDING:begin member -->
A gift that does not count toward the match still goes to the group you gave to. Each group's total is shown after the round closes; who gave what is shown only to members of the group running the round.
<!-- WORDING:end -->

<!-- WORDING:begin member -->
The match is worked out by a published rule from the gifts that counted. Anyone in the group running the round can recompute it.
<!-- WORDING:end -->

<!-- WORDING:begin web3off -->
Funding rounds are not available on this site.
<!-- WORDING:end -->

## Hand-offs (labels the notes must carry; V11)

| Label | To | Content |
|---|---|---|
| `GIFT-ROW` | relayer lane, chief | Route R spec above; caps kind; P45 D-07 testnet-only creation guard blocks real-network funds (C13) |
| `ROUND-PAYOUT-CLASS` | p39/p44 (one-door) via BUILD-GUIDANCE | row-bound payout class (C7); N recipients means N votes on a voted fund |
| `COIN-REGISTRY` | `localnodes_web3` registry owners | per-network coin: address, decimals, EIP-712 name and version, authorisation support flag; the Sepolia entry has the address only |
| `V4-251-FEE` | v4 via `V4-NOTES.md` | conflict 6: card-in and own-wallet chip-in need a sponsored fee or wait |
| `S8-CARD` | build lanes, chief | spike card below |
| `QF-VECTORS` | funds lane | shared integer vectors, two implementations |
| `COUNSEL-LIST` | chief via `TODO-MAP.md` | the nine questions (withheld from the public copy: legal work) |

### S8-CARD (spike; per candidate network; no money moved by the lane)
**Must show:** (1) the deployed coin's version and functions on each network, from the explorer's verified source (on Gnosis: which of the two bridged tokens is which, and whether either has `transferWithAuthorization`); (2) gas of one `transferWithAuthorization` versus a plain transfer; (3) what the sign-in modal shows for a typed transfer authorisation (hex or fields) and whether the signature comes back low-s on at least ten tries (shares S1); (4) a receipt from a sponsored send on an OP-stack and an Arbitrum network, with `gasUsed × effectiveGasPrice` set against the true fee; (5) whether WaaP allows one project to carry several origins and who may fund it. **Pass:** numbers for every network. **Record assumes meanwhile:** Route R wherever the coin supports it; nothing waits on S8.

## Assumptions Log

| # | Claim | Section | Risk if wrong |
|---|---|---|---|
| A1 | Circle issues no native USDC on Gnosis (its page lists none) | S8 | Native USDC with EIP-3009 there |
| A2 | Which Gnosis token is the Omnibridge `PermittableToken` and which runs Circle's FiatToken code (addresses from a docs summary and a forum link) | S8 | Check 2 on Gnosis flips either way |
| A3 | Each Circle proxy on the four networks runs v2.2 or exposes a usable form | S8 | `buildGift` uses the other selector |
| A4 | Arbitrum receipts' `gasUsed` includes the L1 part | S8 | Cap miss as on OP-stack |
| A5 | The sign-in wallet returns low-s typed-data signatures | Route R | Every gift fails; S8-CARD, shared with S1 |
| A6 | `Transfer` and `AuthorizationUsed` events as in EIP-3009 | Route R | Counting reads other fields |
| A7 | Drupal core keeps account mail unique | Defences | One-email claim weaker |
| A8 | Counsel's list is complete | Counsel | More questions |
| A9 | Gnosis has no L1 data fee | S8 | none expected |

## Open Questions

1. Which network? His (F16, F17). Fit table above; no pick.
2. Route R or Route W for gifts? Lane position R; S8-CARD (5) decides W's feasibility. Not his unless W needs a credential.
3. The value of per-giver cap, project cap, minimum gift, minimum tenure, maximum recipients: settings of the opening decision; no default invented here.
4. Who builds the round-payout class? p39/p44 (`ROUND-PAYOUT-CLASS`), chief to place.

## Environment Availability

Documents only. Local tools used: bash, python3, node (viem from the P45 relayer's `node_modules`, to compute selectors), pdftotext (on the paper). No chain, relayer, wallet or explorer call; explorers returned 403 to the fetch. PHP 8.3.6 with `gmp` is present on this machine [printed]; the deployed image was not checked.

## Validation Architecture

Deliverables are documents; validation is a bash script in the phase folder, `06-checks.sh`, checking the record `06-DECISION-RECORD.md` (`REC`). The record uses fixed section names `## Register quotes`, `## Decisions carried` (rows `| D-01 |` ... `| D-19 |`), `## Conflicts` (rows `| 1 |` ... `| 14 |`), `## Paper test` (rows `| co-op house |` ... `| giving project |`, `| web3-off |`), `## Corrections to earlier research`, `## Files written`. Member wording sits in `<!-- WORDING:begin member -->` regions (at least four) and web3-off wording in `<!-- WORDING:begin web3off -->`; technical text goes between `<!-- HOW:begin -->` and `<!-- HOW:end -->`. **Each of ARCH-02, ARCH-12, ARCH-13 gets its own line** with its status words (V4 reads line by line). Worked QF examples are `<!-- QFEX ... -->` comments (V12 recomputes them with `math.isqrt`). Every code citation carries "unverified, code reading" on the same line (V13): a decisions row that quotes D-03 or D-14's file paths adds the label. V4 and V13 fire on verbatim copies of CONTEXT's stale D-01, D-05, D-16 and D-17 text: the record amends them, it does not paste them. **Every line naming ARCH-12 carries "not yet answered"** (or sits in a path under `lead-handoff/questions/`).

**What ran** (scratch inputs in `/tmp/claude-1001/-home-dev-orca-workspaces-fresh3-orca-architecture/2aec9bbc-08b4-4440-95f9-3955a6b7bda7/scratchpad/`; nothing in the repo changed except this file): the fenced block below was **extracted from this file** (`awk` between the fences) as the very last step, after every edit, and sourced. (1) A generated record (`trial-good.md`: 18 register phrases, 19 decision rows, 14 conflict rows, seven paper-test rows, four member regions, one web3-off region, three `QFEX` lines, status lines, labels): `all` silent. (2) A second record built from **this file's own sections** (D-01..D-19 rows from CONTEXT with D-01, D-03, D-14, D-17 replaced by amended one-liners, then Summary, Corrections, Code facts, S8, QF, Defences, Counsel, Pitfalls, ARCH-12 draft, Conflicts, Paper-test seed, Register quotes, Wording drafts, Hand-offs, Files written). The first run fired V4 and V13 on this file's own seed lines (ARCH-12 without "not yet answered", a quoted stale ARCH-02 status, code citations without their label, ARCH-13 called open in a quoted phrase); the seeds were fixed and the V4 pattern for ARCH-13 widened (`until he answers`, `is his`); the rerun is silent. Verbatim CONTEXT D-01, D-03, D-14, D-17 still fire V4 or V13 (correct: the record amends them, it does not paste them). (3) `all` and `selftest` rerun on both records with that final extraction (the second record rebuilt from the final text): silent, and `selftest` on both: `selftest: caught 19 of 19` (date after today; web3-off row removed; ruling date changed; ruling words not quoted; D-07 row removed; conflict 9 removed; ruled id called open; ARCH-12 without "not yet answered"; ARCH-13 called open; practice round designed; chain word in member wording; "pay the fee yourself"; forbidden promise word; wrong QFEX total; code cite without its label; path outside the lane; v9 with a stray changed file; v7 with an extra open question file; v11 with notes lacking labels). (4) V7 and V9 also ran **read-only against the real questions folder and the real git tree**, not scratch (rule said scratch only; nothing was written): V7 silent on the existing ARCH-12 file with no extra file; V9 silent (the untracked `state.json`, the exempt v4 ledger, the new phase 7 folder and this file are all inside the lane). Earlier fixes: the project cap applies to every project; V7 checks extra files before its early return; V4 reads one status per line; V7 flags only "ceiling", "one approver", "second approver" in Options. Against the real record nothing ran: it does not exist yet.

### Test Framework
| Property | Value |
|----------|-------|
| Framework | bash (`grep`, `awk`, `perl`, `python3 -I`, `git`) |
| Config file | none; Wave 0 writes `06-checks.sh` |
| Quick run command | `bash 06-checks.sh quick` (V1-V6, V8) |
| Full suite command | `bash 06-checks.sh all`, then `bash 06-checks.sh selftest` |

### Phase Requirements → Test Map
| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| ROUND-01 | D-01..D-19 each carried; QF example reproduces; no practice round | doc | V3, V12, V5 | Wave 0 |
| ROUND-01..03 | ids and spike names present; research lines corrected | doc | V3 | Wave 0 |
| ROUND-02 | rulings quoted `ID (MM-DD)` and verbatim, never beside "open"; statuses of ARCH-02/12/13 | doc | V1, V4 | Wave 0 |
| ROUND-02 | ARCH-12 (not yet answered) is one legal question, no ceiling, no second file | doc | V7 | no (plans align the existing file) |
| ROUND-03 | six rows plus web3-off | doc | V2 | Wave 0 |
| all | member wording: no chain words, no paying a fee yourself, no forbidden promise words | doc | V6 | Wave 0 |
| all | dates, files, notes, code labels | repo | V8-V11, V13 | Wave 0 |

```sh
REC=${REC:-.planning/workstreams/architecture/phases/06-funding-rounds-with-real-money/06-DECISION-RECORD.md}
REG=${REG:-.planning/RULINGS-REGISTER.md}
QDIR=${QDIR:-$HOME/Code/localnodes/lead-handoff/questions}
LANE=.planning/workstreams/architecture
BASE=${BASE:-bcbd08d2}
TODAY=2026-11-24
IDS="F28 D17 F1 F2 F5 F6 F7 F11 F13 F16 F20 F24 G1 W21 X5 H4 H14 D18"
cell() { grep -E "^\| *$1 *\|" "$REG" | head -1 | awk -F'|' -v c="$2" '{print $c}'; }   # c=3 ruling, 4 his words, 5 date
# id|phrase paraphrased from the register (column 3 of the table = his words; F13, F16, F20, H14 hold none, so the ruling cell is quoted)
QUOTES='F28|a real-money thing, not a practice-money one
D17|an open-ended spending permission as risky
F1|a user-experience hurdle that members should not have to deal with
F2|the host cannot afford to sponsor communities
F6|more important and more limiting, the networks WaaP supports
F7|both possibilities may be wanted
F11|he agreed
F13|No member screen shows a wallet, seed phrase, gas, network or token name
F16|Network-agnostic; Sepolia for testing only; no mainnet registry entries until he picks the launch network.
F20|nothing a visitor reads may say or imply that money can only move by a vote
F24|whether cookie jar features should be enabled through configuration and off by default to keep things simple
G1|members should feel free to talk without feeling that someone can snoop
W21|too pedantic
X5|enthusiastic about panarchy
H4|not to be made the bottleneck
H14|(withheld from the public copy: legal work)
D18|an onchain, transparent, reviewable record'
region() { awk -v n="$1" '/<!-- WORDING:begin /{r=$3; on=(r==n); next} /<!-- WORDING:end/{on=0; next} /<!-- HOW:begin/{h=1; next} /<!-- HOW:end/{h=0; next} on&&!h{print}' "$REC"; }
sec() { sed -n "/^## $1/,/^## /p" "$REC"; }
v1() { for id in $IDS; do d=$(cell $id 5 | grep -oE '[0-9]{2}-[0-9]{2}' | head -1); [ -n "$d" ] || { echo "NO REGISTER ROW $id"; continue; }
    grep -qE "\b$id \($d\)" "$REC" || echo "V1 MISSING $id ($d)"; done
  grep -qE '\bF28 \(11-24\)' "$REC" || echo "V1 MISSING F28 (11-24) amendment"
  printf '%s\n' "$QUOTES" | while IFS='|' read -r id ph; do
    { cell $id 2; cell $id 3; cell $id 4; } | grep -qF -- "$ph" || echo "V1 SCRIPT PHRASE NOT IN REGISTER $id"
    grep -qF -- "$ph" "$REC" || echo "V1b NOT QUOTED $id: $ph"; done; }
v2() { s=$(sec 'Paper test')
  for g in "co-op house" "market vendor" "maker space studio" "meetup chapter" "online guild" "giving project"; do
    echo "$s" | grep -q "^| $g |" || echo "V2 MISSING $g"; done
  echo "$s" | grep -q '^| web3-off |' || echo "V2 MISSING web3-off row"; }
v3() { s=$(sec 'Decisions carried'); for n in $(seq -w 1 19); do echo "$s" | grep -qE "^\| *D-$n *\|" || echo "V3 MISSING row D-$n"; done
  c=$(sec 'Conflicts'); for n in $(seq 1 14); do echo "$c" | grep -qE "^\| *$n *\|" || echo "V3 MISSING conflict $n"; done
  for r in ROUND-01 ROUND-02 ROUND-03 S8-stablecoin Q1 Q2 Q3 Q4 Q5 Q6 Q7 Q8; do grep -qE "\b$r\b" "$REC" || echo "V3 MISSING $r"; done
  k=$(sec 'Corrections to earlier research'); for w in 'ARCHITECTURE' 'STACK' 'FEATURES' 'PITFALLS'; do echo "$k" | grep -q "$w" || echo "V3 corrections section lacks $w"; done; }
NEG='s/Open Social//gi; s/feel open to communicate//g; s/while open//gi; s/open (decision|round|rounds)//gi; s/(not|never called|never) open//gi; s/open(s|ed)? (a )?real[- ](money )?(fund|round)//gi; s/open an? (matching )?pool//gi'
v4() { perl -pe "$NEG" "$REC" | grep -nE "\b($(echo $IDS | tr ' ' '|'))\b" | grep -niE '\bopen\b' | sed 's/^/V4 ruled id beside "open": /'
  grep -nE '\bARCH-12\b' "$REC" | grep -v 'not yet answered' | grep -v 'lead-handoff/questions/' | sed 's/^/V4 ARCH-12 without "not yet answered": /'
  grep -nE '\bARCH-13\b' "$REC" | grep -viE 'closed|decided' | sed 's/^/V4 ARCH-13 not closed\/decided: /'
  grep -nE '\bARCH-13\b' "$REC" | grep -iE 'not yet answered|still open|owner.s question|until he answers|is his\b' | sed 's/^/V4 ARCH-13 called open: /'
  grep -nE '\bARCH-02\b' "$REC" | grep -iE 'not yet answered|waiting for him' | sed 's/^/V4 ARCH-02 called unanswered: /'; }
v5() { grep -niE 'practice[- ]money (round|gift|giving)|practice round|test[- ]network round|rehears\w* round|round[^.]{0,30}practice money' "$REC" | grep -viE '\b(no|not|never|nor|without|none|dropped|amended|superseded|forbid\w*|anti-feature)\b' | sed 's/^/V5 practice-money round designed: /'
  { region member; region web3off; } | grep -niE 'practice|test money|test coins' | sed 's/^/V5 practice words in member wording: /'; }
v6() { m=$(grep -c '<!-- WORDING:begin member' "$REC"); w=$(grep -c '<!-- WORDING:begin web3off' "$REC")
  [ "$m" -ge 4 ] && [ "$w" -ge 1 ] || echo "V6 WORDING regions missing (member $m, web3off $w)"
  { region member; region web3off; } | grep -niE "cannot be spent|can only be spent|guarantee|risk.?free|tamper.?proof|immutable" | sed 's/^/V6 forbidden promise word: /'
  region member | grep -niE '\b(wallet|blockchain|on-?chain|ethereum|sepolia|gnosis|arbitrum|optimism|polygon|gas|signature|signed|hash|transaction|calldata|nonce|siwe|eip|multisig|safe|token|network|usdc|stablecoin|erc)\b' | sed 's/^/V6 chain word in member wording: /'
  region member | grep -niE "fee yourself|your own fee|own fee|from your own|you (can |may |will |must )?(pay|cover)[^.]{0,25}fee|pay[^.]{0,12}your own" | sed 's/^/V6 member wording offers paying a fee yourself: /'
  region web3off | grep -niE '\b(round is|round runs|match|pool)\b' | grep -viE 'not available' | sed 's/^/V6 web3-off wording mentions a round: /'; }
v7() { ls "$QDIR"/ARCH-13-*.md "$QDIR"/*ceiling*.md "$QDIR"/ARCH-1[4-9]-*.md 2>/dev/null | sed 's/^/V7 extra open question file: /'
  f=$(ls "$QDIR"/ARCH-12-*.md 2>/dev/null | head -1); [ -n "$f" ] || { echo "V7 NO FILE ARCH-12"; return; }
  for h in "## The plain fact" "## What you already said" "## Options" "## Recommendation"; do grep -qxF "$h" "$f" || echo "V7 ARCH-12 lacks '$h'"; done
  grep -q 'Not yet answered' "$f" || echo "V7 ARCH-12 lacks 'Not yet answered'"
  grep -qE '\(register [A-Z][0-9]+\)' "$f" || echo "V7 ARCH-12 quotes no register row"
  [ "$(grep -c 'One decision' "$f")" = 1 ] || echo "V7 ARCH-12 is not exactly one decision"
  awk '/^## Options/{o=1;next} /^## /{o=0} o' "$f" | grep -iE 'ceiling|one approver|second approver' | sed 's/^/V7 ARCH-12 Options carries a second question: /'
  :; }
v8() { { grep -noE '20[0-9]{2}-[0-9]{2}-[0-9]{2}' "$REC" | awk -F: -v t=$TODAY '$2>t{print "V8 date after today: " $0}'
  grep -noE '\((11-(2[5-9]|3[01])|12-[0-3][0-9])\)' "$REC" | sed 's/^/V8 date after today: /'; }; }
changed() { if [ -n "${CHANGED+x}" ]; then printf '%s\n' "$CHANGED"; else git diff --name-only "$BASE"; git ls-files --others --exclude-standard; fi; }
v9() { changed | grep -v "^$LANE/" | grep -v '^\.planning/workstreams/v4/\.verification-ledger\.json$' | grep -v '^$' | sed 's/^/V9 outside the lane: /'
  changed | grep -E '^\.planning/workstreams/v4/' | grep -v 'verification-ledger' | sed 's/^/V9 v4 file touched: /'; }
v10() { sec 'Files written' | grep -E '^- ' | grep -vE '^- (`?\.planning/workstreams/architecture/|`?~/Code/localnodes/lead-handoff/questions/ARCH-12-matching-pool-legal-view\.md)' | sed 's/^/V10 path outside the lane: /'; }
v11() { for p in GIFT-ROW ROUND-PAYOUT-CLASS COIN-REGISTRY V4-251-FEE S8-CARD QF-VECTORS COUNSEL-LIST; do
    grep -q "$p" "$REC" || echo "V11 record lacks $p"
    cat "${ND:-$LANE}/V4-NOTES.md" "${ND:-$LANE}/TODO-MAP.md" "${ND:-$LANE}/BUILD-GUIDANCE-1124.md" 2>/dev/null | grep -q "$p" || echo "V11 notes lack $p"; done; }
v12() { grep -o '<!-- QFEX [^>]*-->' "$REC" | python3 -I -c '
import sys, re
from math import isqrt
bad = 0; seen = 0
for line in sys.stdin:
    seen += 1
    f = dict(re.findall(r"(\w+)=(\S+)", line))
    pool = int(f["pool"]); cap = int(f.get("cap", 0))
    P = {k[1:]: [int(x) for x in v.split(",")] for k, v in f.items() if re.fullmatch(r"p[A-Za-z]", k)}
    U = {p: sum(2 * isqrt(a * b) for i, a in enumerate(cs) for b in cs[i + 1:]) for p, cs in P.items()}
    if cap: U = {p: min(u, cap) for p, u in U.items()}
    tot = sum(U.values())
    m = dict(U) if tot <= pool else {p: u * pool // tot for p, u in U.items()}
    m = {p: v // 10000 * 10000 for p, v in m.items()}
    want = {k[1:]: int(v) for k, v in f.items() if re.fullmatch(r"m[A-Za-z]", k)}
    if m != want or sum(m.values()) > pool or int(f["total"]) != sum(m.values()):
        print("V12 QFEX does not reproduce:", line.strip(), "->", m, sum(m.values())); bad = 1
if not seen: print("V12 no QFEX example in the record")
'; }
v13() { grep -nE 'code reading' "$REC" | grep -E '\bHIGH\b' | sed 's/^/V13 HIGH beside code reading: /'
  for c in 'GroupTreasuryService.php' 'TreasuryPaymentBuilder.php' 'ExecutionPipeline.php' 'SafeTransactionController.php' 'allowlist.js' 'safeExec.js'; do
    grep -n "$c" "$REC" | grep -v 'unverified, code reading' | sed "s/^/V13 $c cited without 'unverified, code reading': /"; done; }
all() { v1; v2; v3; v4; v5; v6; v7; v8; v9; v10; v11; v12; v13; }
selftest() { base=${REC}; t=$(mktemp -d); n=0; c=0
  try() { n=$((n+1)); sed -E "$3" "$base" > "$t/r.md"; out=$(REC="$t/r.md" $2 2>&1); if [ -n "$out" ]; then c=$((c+1)); else echo "selftest MISSED: $1"; fi; }
  out=$(all 2>&1 | grep -vE '^V(7|9|11)'); [ -z "$out" ] || { echo "selftest: base record is not clean"; echo "$out" | head -5; }
  try "date after today" v8 '$a (2026-12-0'1')'
  try "web3-off row removed" v2 '/^\| web3-off \|/d'
  try "ruling date changed" v1 's/F5 \(11-11\)/F5 (11-12)/g'
  try "ruling not quoted" v1 's/enthusiastic about panarchy/panarchy/g'
  try "D-07 row removed" v3 '/^\| *D-07 *\|/d'
  try "conflict 9 row removed" v3 '/^\| *9 *\|/d'
  try "ruled id called open" v4 '$a F6 (11-11) is open'
  try "ARCH-12 without not yet answered" v4 '$a ARCH-12 is awaiting him.'
  try "ARCH-13 called open" v4 '$a ARCH-13 is not yet answered.'
  try "practice round designed" v5 '$a A practice round is designed for new members.'
  try "chain word in member wording" v6 's/<!-- WORDING:begin member -->/&\nYour wallet pays gas./'
  try "pay the fee yourself" v6 's/<!-- WORDING:begin member -->/&\nYou can pay the fee yourself./'
  try "forbidden promise word" v6 's/<!-- WORDING:begin member -->/&\nThe pool cannot be spent any other way./'
  try "QFEX total wrong" v12 's/total=[0-9]+/total=1/'
  try "code cite without label" v13 's/unverified, code reading/read/g'
  try "path outside the lane" v10 '$a - `html/modules/custom/foo.php`'
  CHANGED='html/modules/custom/foo.php' REC="$base" v9 | grep -q . && c=$((c+1)) || echo "selftest MISSED: v9"; n=$((n+1))
  mkdir -p "$t/q"; : > "$t/q/ARCH-13-x.md"; QDIR="$t/q" REC="$base" v7 | grep -q 'extra open question file' && c=$((c+1)) || echo "selftest MISSED: v7 extra file"; n=$((n+1))
  ND="$t" REC="$base" v11 | grep -q . && c=$((c+1)) || echo "selftest MISSED: v11"; n=$((n+1))
  echo "selftest: caught $c of $n"; rm -rf "$t"; }
if [ "${BASH_SOURCE[0]}" = "$0" ]; then case "${1:-all}" in
  selftest) selftest;; quick) v1; v2; v3; v4; v5; v6; v8;; all) all;;
  V[0-9]*|v[0-9]*) "$(echo "$1" | tr A-Z a-z)";; *) echo "usage: 06-checks.sh V1..V13|quick|all|selftest";; esac; fi
```

The plan wraps this as `bash 06-checks.sh V1..V13 | quick | all | selftest`. `BASE` defaults to `bcbd08d2` (HEAD when this research was written); the plans may set it to their own start commit.

### Sampling Rate
- **Per task commit:** `bash 06-checks.sh quick` and `V9`; **per wave merge:** `all`.
- **Phase gate:** all silent, `selftest` catches every case, then a read-through that no tag is stronger than here.

### Wave 0 Gaps
- [ ] `06-DECISION-RECORD.md` skeleton with the fixed headings and markers; `06-checks.sh` with `selftest`
- [ ] `V4-NOTES.md`, `TODO-MAP.md`, `BUILD-GUIDANCE-1124.md`: add the seven labels (V11)
- [ ] `QD/ARCH-12-matching-pool-legal-view.md` aligned to the draft (V7); no other question file

## Security Domain

`security_enforcement` is absent from `.planning/config.json` (as phase 5 found): treated as enabled.

| ASVS | Applies | Control |
|---|---|---|
| V2 Authentication | yes | recovered signer equals the account's linked address; relayer re-checks |
| V3 Session | yes | one-use nonce per gift, short `validBefore` |
| V4 Access Control | yes | who may run, take part, give, void: one reader check; no admin bypass (G1) |
| V5 Input Validation | yes | recipients from read-back; integer amounts; caps server-side |
| V6 Cryptography | yes | the coin's own EIP-3009; viem; no custom scheme |
| V8 Data Protection | yes | per-giver rows to the running group only |
| V11 Business Logic | yes | integer rule, caps, row-bound payout, idempotency |

| Threat | STRIDE | Mitigation |
|---|---|---|
| Fake accounts take the pool | Spoofing | project cap, α published, cluster discounting later |
| Hostile site asks for a transfer signature | Spoofing | amount and group beside the prompt; short window; `to` shown |
| Replay or front-run of an authorisation | Tampering | nonce; `to` fixed in the signed data; used-nonce treated as success |
| Fee wallet drained by gift traffic | Denial of service | gift ledger kind, per-site and per-giver limits |
| Payout redirected inside the approved total | Tampering | row-bound class (C7) |
| Double payout | Tampering | link keeps a spent total; one payment per row; idempotency per row |
| Issuer freeze or depeg | Denial of service | pay rows separately; coin read from the registry |
| Per-giver rows leak | Information disclosure | rows to the running group only; chain detail named in "How this works" |

## Sources

- **`Read` this session:** the five `CT` files and the registry yml named in "Code facts"; `06-CONTEXT.md`, `06-DISCUSSION-LOG.md`, `REQUIREMENTS.md`, `STATE.md`, `05-RESEARCH.md`.
- **Printed (`sed`, `grep`, `git show`, `python`, `pdftotext`):** relayer `main` files and the `fund-create` allowlist diff; P45 45-CONTEXT; ROADMAP phase 6; MILESTONE-ASSUMPTIONS; register rows; PITFALLS, STACK, ARCHITECTURE, FEATURES; `QF`; `QD` INDEX, ARCH-02, ARCH-12, ARCH-13; phase 2-5 CONTEXT; the arXiv 1809.06421v2 PDF (Def. 7, 5.1, 5.2).
- **Summarising fetch:** developers.circle.com (USDC addresses); circle.com/en/bridged-usdc; github.com/circlefin/stablecoin-evm (`FiatTokenV2_2.sol`, `ECRecover.sol`); github.com/omni/tokenbridge-contracts (`PermittableToken.sol`); eips.ethereum.org/EIPS/eip-3009; docs.waap.human.tech (`for-apps/gastank`, `networks/evm`); docs.wallet.human.tech/guides/sign (search); docs.gnosischain.com; governance.aave.com post on Gnosis USDC.e; docs.arbitrum.io; docs.optimism.io; ethresear.ch/t/5553; arxiv.org/abs/2010.01193; (withheld from the public copy: legal work).
- **Not checked:** deployed coin versions and explorer sources; Circle's Gnosis plans; card-in providers; counsel.

## Metadata

**Confidence breakdown:** standard stack MEDIUM (nothing new); architecture MEDIUM (plans and code read, nothing run); S8 MEDIUM (primary sources via summarising fetch; on-chain state unread); QF rule MEDIUM (definition from the paper; the integer rule is the lane's, tested on three examples only); counsel LOW (list only).
**Not done by design:** no `research-store put`, no commit, no run of the product, chain, wallet or relayer; the existing ARCH-12 file was read, not edited.
**Research date:** 2026-11-24. Lane facts (P45, relayer branches) move hourly; re-read before the plans cite them.

## Files written
- `.planning/workstreams/architecture/phases/06-funding-rounds-with-real-money/06-RESEARCH.md`
