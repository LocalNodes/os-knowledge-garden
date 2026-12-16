# Phase 6: Funding rounds with real money - Context

**Gathered:** 2026-11-24 (third lead)
**Status:** Ready for planning
**Mode:** assumptions (one `gsd-assumptions-analyzer`, opus; the lane lead decided each point, H6, H37)

<domain>
## Phase Boundary

Designs on paper a real-money quadratic funding round end to end (ROUND-01..03): where it runs, the matching pool, who gives and who receives, the payout as one money decision with an amount, and what it waits on (the network, the legal view, sponsoring a member's gift). Builds nothing. No practice-money round is designed (F28 as amended 11-24: he said this would be a real-money thing, not a practice-money one).
</domain>

<decisions>
## Implementation Decisions

Path roots: `CT` = pinned contrib in `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib`; `RL` = relayer repo `/home/dev/hub/gas-sponsor-relayer.git` (read with `git show main:<path>`); `QF` = `.planning/research/regen-1124/qf-round-options.md`. Rulings: F28 (11-08, amended 11-24), D17 (11-20), F1 (11-03), F2 (11-11), F5 (11-11), F6 (11-11), F7 (11-11), F11 (11-12), F13 (11-07), F16 (11-04), F24 (11-20), G1 (11-12), X5 (11-12), H4, H14 (11-11); quote each from `.planning/RULINGS-REGISTER.md` (this branch carries hub main's register) with his words from column 3. Every code finding below is unverified (code reading).

### Where it runs and the pool (ROUND-01)
- **D-01 Where:** our own pages and our own matching maths (capital-constrained QF as a specification, not a dependency), under ARCH-02's working assumption A (amended 2026-11-24, fourth lead: ARCH-02 is closed as a (b) working assumption, `questions/INDEX.md`; never "ruled", never awaiting him). An outside public tally (C) is a later add-on; linking out to another platform (B) is not workable today (`QF` §2, §8, §9: role-gated round creation, mainnet only, our members' wallets cannot connect; Grants Stack closed May 2025) and would need members to bring their own coins, which F1 rules out. What changes under B or C is written in the record.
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
- **D-16 Gifts are not fee-sponsored today, and members never pay the fee:** (F1 (11-03); phase 4 D-19 as amended): the relayer sponsors only Safe sends on registered Safes and a few fixed rows, no member transfer (`RL` `src/allowlist.js`, `src/sends/safeExec.js`); the sign-in wallet is never a Safe. So giving waits, with a plain-words line saying what makes it possible. Designed path: the fee wallet submits a gift the member authorises by signature (a new relayer row on the stablecoin's contract; needs the coin to support it on the launch network, spike S8-stablecoin). Card-in (v4 25.1) is the other route. A third dependency beside the network and the legal view. **Amended 2026-11-24 (fourth lead):** the premise "no own-wallet fee path anywhere" is narrowed: the laptop lead (11-24) closed the own-wallet path for group funds only (set-up and sending); a member's personal shared account keeps its own-wallet create and send. Which rule a round gift falls under: a gift leaves the member, not a fund (D-07), so the group-fund closure does not reach it, but that carve-out protects a working feature and a round gift is a new one, so it is "not forbidden", not "permitted". F28 (11-24), his remark that quadratic funding assumes users have already figured out how to add real money to their wallets, is about the money given, not who pays the fee, so it does not override F1 (11-03), his view that paying the fee is a user-experience hurdle members should not have to deal with. Working position: the sponsored gift stays the designed path; a gift from the sign-in wallet waits under F1; no round screen offers paying the fee yourself; a gift a member sends from their personal shared account with its existing send (own fee, `CT/safe_smart_accounts/src/Controller/SafeTransactionController.php:512`, unverified, code reading) is not removed but does not count toward the match. **Decided, not open** (laptop lead via the chief, msg_4b32f6ef8ed0, 11-24): ARCH-13 is not his; closed as option A, a gift waits until its fee can be covered, under F1 (11-03) and F2 (11-11) (`questions/closed/ARCH-13-round-gift-who-pays-the-fee.md`, INDEX (a)). **Correction 2026-11-24 (fifth lead; laptop lead via the chief):** the group-fund own-wallet closure this amendment cites is withdrawn; F7 stands for creating a group fund (the community's fee wallet by default, the organiser's own wallet as an advanced choice; the organiser's or approver's own-wallet choice stays where today's code has it, shown only to the person who may send). The gift rule does not rest on that closure and is unchanged: a round gift waits until its fee can be covered (ARCH-13, option A, under F1); a gift sent from a member's personal shared account with its own send is not removed and does not count toward the match. Not replanned. **Second correction 2026-11-24 (fifth lead; the owner's fee words via the chief):** sentence A ("covered when it can be, pay it yourself when it cannot; never stuck") now governs fee-paying steps. Whether it changes ARCH-13 (a gift waits until its fee can be covered; a self-paid gift does not count toward the match) is the laptop lead's to say; the lead asked the chief. Until answered, ARCH-13 stands as written. Not replanned. **Correction 2026-11-24 (fifth lead; ARCH-13 now option C, laptop lead via the chief on the owner's 11-24 words):** a gift's fee is covered when the community's fee wallet can cover it; when it cannot, the giver may cover the small fee themselves on the same screen, and the gift counts toward the match exactly the same. A gift never waits on the fee wallet. Wherever D-16 and the plans says a gift waits until its fee can be covered, or that a self-paid gift does not count toward the match, read option C instead; ARCH-13's status stays "decided". Not replanned.
- **D-17 One owner question file, ARCH-12 (real-money rounds: legal view and pool ceiling):** written by this phase's plans: (a) the legal view on a matching pool (the question's wording and the rulings it cites are withheld from the public copy); (b) a pool ceiling while a fund has one approver. Recommendation: a real-money round waits for that legal view (a matching pool between members and groups is a new money flow); no ceiling until he names one. **Amended 2026-11-24 (fourth lead; chief msg_4b32f6ef8ed0):** ARCH-12 carries only (a), the legal view (a (c) question: legal, and contact with the lawyer); filed by the lead on 11-24 as `questions/ARCH-12-matching-pool-legal-view.md`, and this phase's plans keep it in step with the record (as phase 5 does for ARCH-10 and ARCH-11). (b), the pool ceiling, is a working assumption (see D-05).
- **D-18 Network-neutral:** dollars on screen; coin and network read from the network registry; the first paragraph names F16 (11-04); four checks the owner's network choice must pass: a dollar stablecoin reachable by card; sponsoring for gifts (D-16); the sign-in service supports the network and our contracts (F6); the fee cap counts the L1 data fee on OP-stack networks. The first screen of a round says plainly that it is real money.
- **D-19 Web3-off:** no round runs; taking part is a project page only; nothing about rounds appears, runs or errors (BUILD-GUIDANCE rule 3); round features read "not available on this site".

### Claude's Discretion
- The record's layout of the round lifecycle (open, give, close, publish, decide, pay) and the paper-test table.
</decisions>

<canonical_refs>
## Canonical References
- `ROADMAP.md` phase 6; `REQUIREMENTS.md` ROUND-01..03
- `.planning/RULINGS-REGISTER.md` rows F28, D17, F1, F2, F5-F7, F11, F13, F16, F20, F24, G1, W21, X5, H4, H14
- `MILESTONE-ASSUMPTIONS.md` §4a ARCH-02; `~/Code/localnodes/lead-handoff/questions/closed/ARCH-02-funding-rounds-where.md`
- `research/PITFALLS.md` Q1-Q8; `research/STACK.md` Area 6 and S8; `research/ARCHITECTURE.md` §8; `research/FEATURES.md` §4.9, §5.2; `.planning/research/regen-1124/qf-round-options.md`
- `.planning/todos/pending/2026-11-08-quadratic-funding-rounds.md`; v4 `ROADMAP.md` phase 25.1 (read only)
- Phases 1-5 CONTEXT here (locked); `BUILD-GUIDANCE-1124.md`
</canonical_refs>

<code_context>
## Existing Code Insights
Reusable: the group fund relation; the one-door check and decision link (phase 3, v4 39/44); the payment builder (single transfer); the anchor (phase 5); the network registry's token list (`localnodes_web3/config/install/safe_smart_accounts.network.ethereum_sepolia.yml`). Missing: any round code; a sponsored member transfer in the relayer.
</code_context>

<specifics>
## Conflicts recorded
1. "Sponsored by us" (`QF:41`) vs F2: not adopted (already noted in ARCHITECTURE §8).
2. "Sybil control is free" (`QF` §9, STACK) vs per-account uniqueness → D-06 states the limit.
3. "One batch payout" (`QF`, ARCHITECTURE §8, STACK, FEATURES §4.9) vs code → D-14; those research lines are corrected by this phase.
4. "Member-hat holders give" (todo 11-08, PITFALLS Q1, ARCHITECTURE §8) vs phase 2 D-07/D-16 and phase 4 D-16 → D-06.
5. "Gift fees paid by the fee wallet" (ARCHITECTURE §8) vs the relayer → D-16.
6. v4 25.1 criterion 6 (a member chips in from an existing wallet; fee payer unstated) vs F1 → hand to v4 via V4-NOTES: the fee for that path must be sponsored or the step waits. **Correction 2026-11-24 (fifth lead; sentence A, owner's 11-24 fee words):** "or the step waits" is superseded: where the fee wallet cannot cover the chip-in, the member making the gift may cover the small fee themselves on the same screen (ARCH-13 option C); `V4-251-FEE` reads that way. Not replanned.
7. Published giver table (PITFALLS Q2, Q5) vs show totals only and G1 → D-10.
8. "Anything redeemable waits on counsel" (`TODO-SORT-1112.md:35`, research SUMMARY) → D-17 asks him.
9. His 11-08 MACI / clr.fund interest → recorded as his interest, not a rule (MACI archived, clr.fund dormant per `QF` §8).
10. Pool release "a normal passed vote" (todo 11-08) vs ARCH-06 (approvers pay before voting) → D-14.
11. "No public donations, no rounds" (DONATION-COMMUNITIES-1120) vs F28 amended → D-11.
12. FEATURES §5.2 "SWITCH [site]" for running a round vs F28 "a community or group can run" → D-02.
13. A pool gate on one approver vs F11's nudge → D-05.
14. Spike id clash: "S8" here is the stablecoin and gasless-transfer spike (STACK §11, ROADMAP); `04-RESEARCH.md:159` uses S8 for a MultiSend fact: the record writes "S8-stablecoin".
</specifics>

<deferred>
## Deferred / to research (phase 6 research, then spikes for build lanes)
- S8-stablecoin per candidate network (Gnosis, Arbitrum One, Base, OP, Ethereum): which dollar stablecoin, native or bridged; signature-authorised transfer (EIP-3009) or permit plus forwarder.
- The sign-in service's own fee sponsoring: who is billed, whether a community can fund it (F2), whether it can sponsor a stablecoin transfer to a Safe.
- Counsel (H14, Q4): (withheld from the public copy: a legal question).
- Capital-constrained QF: the exact definition from the primary papers; rounding in the coin's smallest unit.
- Cluster discounting (later); card-in to a Safe address per network and tying the giver's account to it (v4 25.1).
</deferred>

---
*Phase: 06-funding-rounds-with-real-money*
