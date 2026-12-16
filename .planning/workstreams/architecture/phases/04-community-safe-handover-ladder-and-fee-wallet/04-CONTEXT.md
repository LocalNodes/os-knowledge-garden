# Phase 4: Community Safe, handover ladder and fee wallet - Context

**Gathered:** 2026-11-24 (late, second lead)
**Status:** Ready for planning
**Mode:** assumptions (one `gsd-assumptions-analyzer`, opus; the lane lead decided each point, H6, H37)

<domain>
## Phase Boundary

Designs on paper the Community Safe from site set-up to the end of the handover to Group Safes, and the fee wallet's refill from it, so no step can lock the fund and no temporary owner remains (CSAFE-01..04). Builds nothing. v4 phase 41 (p41, branch `p41-community-safe`) builds the practice-network set-up step tonight; v4 phase 28 builds the nesting later. This phase writes what they must agree with.
</domain>

<decisions>
## Implementation Decisions

Path roots: `CT` = pinned contrib in `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib` (group_treasury alpha8 `GT`, safe_smart_accounts alpha7 `SSA`, safe_governance alpha3 `SG`, gas_sponsor); `P41` = branch `p41-community-safe`, v4 phase 41 folder. Rulings: F1 (11-03), F2 (11-11), F4 (11-11), F5 (11-11), F6 (11-11), F7 (11-11), F8 (11-12), F11 (11-12), F12, F13 (11-07), F16, F32 (11-24), X5 (11-12); check each quote against `.planning/RULINGS-REGISTER.md` when the record is written.

### Set-up (CSAFE-01)
- **D-01 Home:** the fund of the site's everyone-group, marked by data in the group set-up record ("Community Safe home", phase 1 D-02), never by name or id. A group holds one fund (`CT/group_treasury/src/Service/GroupTreasuryService.php:89-91`) and the relayer's creation route is keyed by group (`gas_sponsor/src/GasSponsorInterface.php:289,308`), so a group-less Safe has no route. The separate-owner Safe stays a written fallback only. (L11; BUILD-GUIDANCE §4; p41 D-08.)
- **D-02 When and who:** an organiser-started step on the organiser checklist, not provisioning (no organiser has a wallet then; p41 D-01..D-03, D-10). First owners: the everyone-group's organisers who have a sign-in wallet; threshold picked by the organiser, starting 1 of 1 with the F11 nudge to name a second approver (F8). The host, the fee wallet and any deployer are never owners. Owners are always read from the chain; site logic never assumes "organiser = owner".
- **D-03 Each condition:** web3 off: no Community Safe, no fee wallet, no step; fund rows read "not available on this site". Funds turned on later: the step appears then (p42's funds-on run creates the fee wallet). Practice network: a practice Safe, never migrated to real money (`SponsoredFundCreation.php:222-224` refuses non-test networks). Real network: on paper only until he picks the network (F16) and answers ARCH-03.
- **D-04 Practice to real on the same site:** today impossible: the creation journal is unique per group with no network (`CT/group_treasury/group_treasury.install:73-74`; "keeps a group's slot for ever", `SponsoredFundCreation.php:405`), and p41 D-05a closes unlink for the community group. **Decision:** a pilot keeps its community when it moves to real money, so the slot becomes per group **and network** (a GT and relayer change, handed to v4 as a new item; F4 "practice first, then real"). A fresh site for real money is the fallback if that change is refused upstream. Reason: F4 reads as the same community growing up, not starting over.
- **D-05 A single-house site that grows:** while the house is the only group, its fund is the Community Safe and there is nothing to hand over (CS5). When a second group arrives, the house's fund stays the house's; its money never moves without its own decision. The organiser checklist then offers "Set up a community fund" for the everyone-group. If the house *was* the everyone-group, the set-up record's "Community Safe home" marker is the one thing that moves, by an organiser action that a house decision approves. Reason: G6 lets a site grow; the house's money is the house's.

### ARCH-03 (owner gate; working assumption C)
**Pre-execution correction 2026-11-24 (fifth lead, phase 9 discuss, item E1):** since the 11-24 sort (`questions/INDEX.md`, amended later on 11-24), ARCH-03 is (a): who pays to create a group fund: the community's fee wallet by default; the organiser may pay from their own wallet as an advanced choice (F7, owner, 11-11: he thought both possibilities may be wanted); members are never made to pay (F1); the fee wallet pays through the fee service's route (lead decision 7); its file is `questions/closed/ARCH-03-community-safe-who-pays.md`. ARCH-07 is (b), closed as working assumption A. Plans 04-01 to 04-04 still write "ARCH-03 (not yet answered)" and "ARCH-07 (not yet answered)" and check V4b requires those strings. Before phase 4 executes, the executor (or a short plan revision) writes "ARCH-03 (answered by F7, F2 and F1, 11-24)" and "ARCH-07 (closed as working assumption A, 11-24)" in their place and changes V4b to require those forms; ARCH-08 keeps "not yet answered". D-06 to D-08 (the address fixed at set-up, created on first use) stay lane design; D-09's options A and B read "if he ever offers money" (INDEX).

- **D-06 Option C at contract level works:** the address commits to owners, threshold, fallback handler and salt (`CT/safe_smart_accounts/src/Safe/PredictedAddress.php:11-25,63`), so only the committed set-up can be created there and money sent first is safe (zkSync-style networks excluded, `ZKSYNC_CHAIN_IDS`). Per-network facts are unverified (spike).
- **D-07 Today's code does not support C:** `start()` is test-network only and sends at once (`SponsoredFundCreation.php:222-224, 310-312`); an uncreated fund shows nothing (`TreasuryViewBuilder.php:136-176`); `SafeReader` refuses an address with no code (`SafeReader.php:42-47`); the creation route is on an unmerged branch (p41 D-07; v4 phase 45 to be planned). C needs a GT release ("fix the address now, create later"), a reader that shows money sent to a not-yet-created address, and the relayer route.
- **D-08 "First use" comes early under C:** fixing the address freezes the owner set; adding a second approver, the first payment, voting set-up and relayer registration (`GasSponsorInterface.php:72-94`) all need the Safe to exist. So C moves the fee to first use; it does not remove the need for first money in the community's fee account (as the ARCH-03 file says). If a second organiser joins before first use, the address is **not** re-predicted after any money was sent to it; the second approver is added after creation.
- **D-09 What changes if he picks otherwise:** A (organiser pays) reopens the organiser-pays route p41 D-05a closed for the community group and needs coin in a sign-in wallet (an onboarding hurdle); **amended 11-24:** it also conflicts with F1 (11-03), members never pay network fees or need test coins; the site sponsors them (his words, paraphrased: a user-experience hurdle that members should not have to deal with), so A stands only as the ARCH-03 file's option that would need him to amend F1 for organisers. B (host pays) is a per-pilot top-up from his money (spending, H4; the remark that the process cannot depend on him, F2). Only the real-network path changes; the payer is a setting, never hard-coded (F7: provide both).

### Handover (CSAFE-02)
- **D-10 Steps, numbered (the ladder's rungs map onto them in the record):**
  1. Created with the organisers as owners (D-02).
  2. A second approver is added.
  3. The community adopts its rules (its decision rules, including its rule-change rule).
  4. Community voting is set up on the Community Safe while the organisers still own it; this adds its Reality module (our creation set-up has no module, `PredictedAddress.php:17`, so it can only come from a later set-up batch, `SG/src/Service/SetupPlanner.php:31-36`).
  5. At least two groups have Group Safes and each has decided, under its own rule-change rule, to join; a protected community decision admits each.
  6. **One atomic batch signed by the organisers:** add every admitted Group Safe, set the new threshold, remove every organiser. Additions come before removals inside the batch; nothing is done one owner at a time (GT's remove call lowers the threshold silently, `CT/group_treasury/group_treasury.module:691`).
  7. Read back owners, threshold, modules, guard and fallback handler; fail loudly on anything else.
  With this order no Group Safe has to sign during the handover. **"Handover step 1"** in phase 2 D-02 means step 5 here: the organiser-to-owner sync is switched off for the Community Safe from the moment the first Group Safe is proposed as an owner (p41 D-20 calls it harmless before that, on practice money).
- **D-11 End threshold:** not carried over from set-up. A community decision at step 6 sets it against the number of Group Safes that can actually act, never "all of them" (CS2: each nested owner multiplies lock-out risk; F8's objection to a static number).
- **D-12 Host never an owner:** checked by the step's own read-back at creation and at each owner change. Gap: `host_addresses` is empty on every site, and `HostPowerCheck::check()` needs a governance record (`SG/src/Service/HostPowerCheck.php:182,550`), so before voting it does not run. Fix handed on: fill `host_addresses` at provisioning through module config (not `config:set`; CLAUDE.md).
- **D-13 A group is ready to become an owner when:** its own fund exists and we created it; its own decision says it joins; a protected community decision admits it; and, only if he picks ARCH-08's B, it is a public or community group (owners are public on chain; phase 2 D-16). Until ARCH-08 is answered no group is refused on this ground; the organisers decide with the plain-words note that owners are public.
- **D-14 Leaving (ARCH-07, phase 1 D-15):** a leaving group's departure never waits on its removal as an owner. The end threshold (D-11) must stay reachable without any one group, so the other owners or a community vote can remove it afterwards.
- **D-15 Nested signatures (the gap):** the pinned verifier accepts only v 27/28 and 31/32 and rejects v 0 and v 1 (`CT/safe_smart_accounts/src/Service/SignatureVerifier.php:262-277`). **Chosen fix: `approveHash`.** A Group Safe approves the Community Safe's transaction hash on chain (by a passed group vote through its Reality module, or by its approvers); the final send carries v = 1 entries; the verifier gains a branch reading `approvedHashes(owner, hash)` from chain (an SSA release). EIP-1271 (v = 0) is kept only for people co-signing in Safe's own app. Reason: `approveHash` needs no fallback handler and no off-chain signature collection, and a Group Safe with no voting can still act through its approvers. With D-10's order it is needed only after the handover, as the owners' backstop (removals, direct actions); community spending goes through the Reality module. Safes we create carry the 1.4.1 compatibility handler (`PredictedAddress.php:17,63`; Sepolia `fallback_handler: ''` resolves to `CanonicalDeployments.php:130`); for a linked outside Safe the read-back checks it.
- **D-16 One vote per group in the community space:** setting up voting on the everyone-group would mint one member token per person (`MembershipQueue::joined`); NEST-02 wants one vote per group, so the community tree's wearers are Group Safes. This needs an SG change (handed to v4 phase 28).

### Money in and the fee wallet (CSAFE-03)
- **D-17 Adding money:** starts as p41's organiser "Add money" page (dollars, a practice-money page, the account ID only inside "How this works"; p41 D-13, D-13a). Members and outside givers adding money, and card payments in (v4 25.1), go to the owner as a look-and-flow mockup later, not designed here (F13, W1).
- **D-18 Refill:** an ordinary payment from the Community Safe to the fee wallet's address through the one door (ARCH-06), with an amount. Before voting: approvers pay it with a linked decision (phase 3 D-07, D-08). After voting: a community vote. No new mechanism (F2).
- **D-19 The empty-wallet deadlock:** a sponsored refill is paid by the wallet it refills (`SSA/src/Controller/SafeTransactionController.php:510-541`), so the record needs: a low-balance notice that proposes the refill before the wallet runs dry (phase 2 D-13's notice); an outside top-up that always works (anyone sends coin straight to the fee wallet; the steward's fee page shows it); otherwise the action waits. **Amended 11-24 (third lead, chief msg_050446c0385e):** no own-wallet exit: F1 (11-03), members never pay network fees or need test coins; the site sponsors them (his words, paraphrased: a user-experience hurdle that members should not have to deal with); F2 (11-11), the community, not the host company, funds its sponsor wallet (his words, paraphrased: the community pays, since the host cannot afford to sponsor communities). Where the fee wallet cannot cover a step, the screen says in plain words that it cannot be done yet and what makes it possible (topping up the community's fee wallet). The pinned controller's own-wallet text (`:512`) is a conflict to report, not an exit to design (unverified, code reading). The same applies to each Group Safe's approval send after the handover. **Correction 2026-11-24 (fifth lead; laptop lead via the chief):** the instruction closing the own-wallet path for group funds is withdrawn and F7 stands: who pays to create a group fund: the community's fee wallet by default; the organiser may pay from their own wallet as an advanced choice (F7, owner, 11-11: he thought both possibilities may be wanted); members are never made to pay (F1). This decision and lead decision 7 keep their substance: no default screen and no refusal message tells a member to pay from their own wallet, the fee wallet is the default and the step waits with a plain-words line; the organiser's or approver's own-wallet choice stays where today's code has it, shown only to the person who may send (`:512`), so it is no longer "a conflict to report". Not replanned: the executor applies this reading where the plans say "no own-wallet exit". **Second correction 2026-11-24 (fifth lead; the owner's fee words via the chief):** sentence A now governs: "Covered when it can be, pay it yourself when it cannot; never stuck: where the community's fee wallet cannot cover a step (empty, fund not listed, limit reached), the person who may do that step is offered the choice to cover the small fee themselves, on the same screen, in plain words. An ordinary member who cannot do the step is never told to pay; they see who will do it. A step that is the site's own act (anchoring a decision record) waits and retries." So D-19's "otherwise the action waits" and lead decision 7's "waiting for the fee service: nothing can leave (a refill included)" are withdrawn: the approver who does the step may cover the fee. An own-wallet set-up of the everyone-group's fund is recorded as the Community Safe when the read-back passes (p41). Listing a fund with the fee service hangs neither on voting set-up nor on who paid to create it (one registration signed by the fund's approvers, planned by p45 after 45-11, not built). Not replanned. The plans' check V13 and the "no personal fee path" rule must be narrowed before phase 4 runs: pre-execution correction E3, dated note at the top of 04-01..04-04.
- **D-20 Which coin:** the fee wallet pays in the network's own coin; funds hold and show dollars (F12). Until he picks the network (F16), the refill is designed in the network's coin and no swap is built; the outside top-up (D-19) covers the gap.

### Hand-off (CSAFE-04)
- **D-21 NEST-01 and v4 phase 28 text:** one merged proposal in V4-NOTES §1 (not a third version): from p41 D-16's text, drop "enabled at creation" (no module at creation) and "with the threshold the organisers chose" (D-11); keep the single-house clause; add the D-10 order, the read-back list, D-13's readiness rule, D-15's `approveHash` choice (the v4 text names EIP-1271 today), D-16 and D-04.
- **D-22 p39's one-door rule needs one more class:** "an owner change or group approval made under a protected community decision". Today a handover batch or a Group Safe's `approveHash` call is none of p39's housekeeping cases, and on a voted fund it would be refused as moving money; on an approver fund phase 3 D-08 refuses links to non-money decisions. Hand to p39/p44 via BUILD-GUIDANCE §2 and §4. (`DirectPaymentRule` source not on the branch yet; unverified.)

### Claude's Discretion
- How the record lays out the ladder table (one row per step with owners, threshold and who signs).
</decisions>

<canonical_refs>
## Canonical References

- `.planning/workstreams/architecture/ROADMAP.md` phase 4; `REQUIREMENTS.md` CSAFE-01..04
- `.planning/RULINGS-REGISTER.md` rows F1, F2, F4-F8, F11-F13, F16, F32, X5, G6
- `.planning/workstreams/architecture/MILESTONE-ASSUMPTIONS.md` L7, L11, §4a ARCH-03, ARCH-07, ARCH-08
- `.planning/workstreams/architecture/research/PITFALLS.md` CS1-CS5, R3; `research/STACK.md` Area 4; `research/ARCHITECTURE.md` §6
- `.planning/gtm/package/COMMUNITY-LADDER-1112.md`
- `~/Code/localnodes/lead-handoff/questions/ARCH-03-community-safe-who-pays.md`
- Branch `p41-community-safe`: v4 phase 41 CONTEXT D-01..D-20 and RESEARCH; branch `p42-fee-wallet` 42-CONTEXT D-05, D-07; branch `voted-fund-refusal` 39-CONTEXT D-01, D-03
- Phases 1-3 CONTEXT here (locked)
</canonical_refs>

<code_context>
## Existing Code Insights
See file:line citations in the decisions. Reusable: the group fund relation, `SponsoredFundCreation`, `PredictedAddress`, `SetupPlanner`/`SetupRunner` batches through the relayer, `HostPowerCheck`.
</code_context>

<specifics>
## Conflicts recorded (for the record and the chief)
1. Three NEST-01 texts (main `v4/REQUIREMENTS.md:99`, p41 D-16, V4-NOTES §1); all say Reality may be "enabled at creation", which our creation cannot do → D-21.
2. Fix named EIP-1271 in v4 vs `approveHash` here → D-15.
3. p39 housekeeping vs handover → D-22.
4. CS1 (one atomic batch) vs research/ARCHITECTURE §6.4 step 5 (one at a time) → D-10; §6.4 is corrected by this phase.
5. ARCH-07 vs owner removal → D-14.
6. Phase 2 D-02 "handover step 1" undefined → D-10.
7. ARCHITECTURE §6.2 vs one vote per group → D-16.
8. F4 vs one creation per group ever → D-04.
9. Plain-words todo "Organizers do not pay fees either" vs F7/ARCH-03 option A → stays a lead reading until ARCH-03 is answered.
10. ARCHITECTURE §6.3 "without extra steps" corrected by p41 D-01 → D-02.
</specifics>

<deferred>
## Deferred / to research (spikes for build lanes)
- **S4 (fork test, funds/voting lane):** Group Safe `approveHash` then `execTransaction` with v = 1; the atomic add/threshold/remove batch with `prevOwner` read in batch order; reading `approvedHashes` from PHP.
- **Relayer (source not in this workspace):** whether `/send/safe-exec` accepts v = 0/1; whether an approver-only Community Safe can register (`registerGroup` needs a voting space); target allowlist; the unmerged `/send/safe-create` route.
- Safe 1.4.1 `setup()` `payment`/`paymentReceiver` as another ARCH-03 answer (the relayer refuses fee refunds today, `GasSponsorInterface.php:98-99`).
- Per candidate network: canonical factory, singleton and handler present; same CREATE2 address; money sent on the wrong network.
- Fee-wallet coin and the L1 data fee missing from the spend cap (R3).
- Whether a card provider accepts a not-yet-created address (v4 25.1).
- Whether a registry-set custom fallback handler changes the answer for Group Safes made later.

## Unverified
Relayer behaviour; per-network facts; `DirectPaymentRule` source; linked outside Safes' handlers.
</deferred>

---
*Phase: 04-community-safe-handover-ladder-and-fee-wallet*
