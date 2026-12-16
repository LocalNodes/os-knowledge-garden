# Phase 4: Community Safe, handover ladder and fee wallet - Research

**Researched:** 2026-11-24 (late, second lead)
**Domain:** Safe 1.4.1 owner management and signature checks; the pinned `group_treasury` / `safe_smart_accounts` / `safe_governance` / `gas_sponsor` code; the relayer (`gas-sponsor-relayer`); v4 phases 39, 41, 42, 45. Decision-record work only: nothing installed, built or run; no chain, RPC or fork call.
**Confidence:** MEDIUM for what source files say (contract source at tag `v1.4.1` and our code were opened this session). Every behaviour inferred by reading code is headed or labelled **unverified, code reading** and none is rated HIGH: no run exists. Nothing here is a run result.

**Tags used.** `[VERIFIED: path:lines]` = opened with the Read tool this session, value quoted beside it. `[PRINTED: path:lines]` (the lower tier: cited, not verified) = shown with `sed`/`awk`/`git show`, not opened with Read (counts as cited, not verified). `[ASSUMED]` = training knowledge. `CT` = `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib` (group_treasury `GT` alpha8, safe_smart_accounts `SSA` alpha7, safe_governance `SG` alpha3, `gas_sponsor`). `RELAY` = bare repo `/home/dev/hub/gas-sponsor-relayer.git` (`main` 834f82d; `fund-create` 601e78e, 19 commits ahead), read with `git show`, never checked out. `SAFE` = safe-global/safe-smart-account tag `v1.4.1`, files fetched from raw.githubusercontent.com into the scratchpad. `P39` = `/home/dev/orca/workspaces/fresh3-orca/voted-fund-refusal/repos/work/safe_smart_accounts` (commit d1bd589, outside git, moving).

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions
Path roots: `CT` = pinned contrib in `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib` (group_treasury alpha8 `GT`, safe_smart_accounts alpha7 `SSA`, safe_governance alpha3 `SG`, gas_sponsor); `P41` = branch `p41-community-safe`, v4 phase 41 folder. Rulings: F1 (11-03), F2 (11-11), F4 (11-11), F5 (11-11), F6 (11-11), F7 (11-11), F8 (11-12), F11 (11-12), F12, F13 (11-07), F16, F32 (11-24), X5 (11-12); check each quote against `.planning/RULINGS-REGISTER.md` when the record is written.

### Set-up (CSAFE-01)
- **D-01 Home:** the fund of the site's everyone-group, marked by data in the group set-up record ("Community Safe home", phase 1 D-02), never by name or id. A group holds one fund (`CT/group_treasury/src/Service/GroupTreasuryService.php:89-91`) and the relayer's creation route is keyed by group (`gas_sponsor/src/GasSponsorInterface.php:289,308`), so a group-less Safe has no route. The separate-owner Safe stays a written fallback only. (L11; BUILD-GUIDANCE §4; p41 D-08.)
- **D-02 When and who:** an organiser-started step on the organiser checklist, not provisioning (no organiser has a wallet then; p41 D-01..D-03, D-10). First owners: the everyone-group's organisers who have a sign-in wallet; threshold picked by the organiser, starting 1 of 1 with the F11 nudge to name a second approver (F8). The host, the fee wallet and any deployer are never owners. Owners are always read from the chain; site logic never assumes "organiser = owner".
- **D-03 Each condition:** web3 off: no Community Safe, no fee wallet, no step; fund rows read "not available on this site". Funds turned on later: the step appears then (p42's funds-on run creates the fee wallet). Practice network: a practice Safe, never migrated to real money (`SponsoredFundCreation.php:222-224` refuses non-test networks). Real network: on paper only until he picks the network (F16) and answers ARCH-03.
- **D-04 Practice to real on the same site:** today impossible: the creation journal is unique per group with no network (`CT/group_treasury/group_treasury.install:73-74`; "keeps a group's slot for ever", `SponsoredFundCreation.php:405`), and p41 D-05a closes unlink for the community group. **Decision:** a pilot keeps its community when it moves to real money, so the slot becomes per group **and network** (a GT and relayer change, handed to v4 as a new item; F4 "practice first, then real"). A fresh site for real money is the fallback if that change is refused upstream. Reason: F4 reads as the same community growing up, not starting over.
- **D-05 A single-house site that grows:** while the house is the only group, its fund is the Community Safe and there is nothing to hand over (CS5). When a second group arrives, the house's fund stays the house's; its money never moves without its own decision. The organiser checklist then offers "Set up a community fund" for the everyone-group. If the house *was* the everyone-group, the set-up record's "Community Safe home" marker is the one thing that moves, by an organiser action that a house decision approves. Reason: G6 lets a site grow; the house's money is the house's.

### ARCH-03 (owner gate; working assumption C)
- **D-06 Option C at contract level works:** the address commits to owners, threshold, fallback handler and salt (`CT/safe_smart_accounts/src/Safe/PredictedAddress.php:11-25,63`), so only the committed set-up can be created there and money sent first is safe (zkSync-style networks excluded, `ZKSYNC_CHAIN_IDS`). Per-network facts are unverified (spike).
- **D-07 Today's code does not support C:** `start()` is test-network only and sends at once (`SponsoredFundCreation.php:222-224, 310-312`); an uncreated fund shows nothing (`TreasuryViewBuilder.php:136-176`); `SafeReader` refuses an address with no code (`SafeReader.php:42-47`); the creation route is on an unmerged branch (p41 D-07; v4 phase 45 to be planned). C needs a GT release ("fix the address now, create later"), a reader that shows money sent to a not-yet-created address, and the relayer route.
- **D-08 "First use" comes early under C:** fixing the address freezes the owner set; adding a second approver, the first payment, voting set-up and relayer registration (`GasSponsorInterface.php:72-94`) all need the Safe to exist. So C moves the fee to first use; it does not remove the need for first money in the community's fee account (as the ARCH-03 file says). If a second organiser joins before first use, the address is **not** re-predicted after any money was sent to it; the second approver is added after creation.
- **D-09 What changes if he picks otherwise:** A (organiser pays) reopens the organiser-pays route p41 D-05a closed for the community group and needs coin in a sign-in wallet (an onboarding hurdle). B (host pays) is a per-pilot top-up from his money (spending, H4; the remark that the process cannot depend on him, F2). Only the real-network path changes; the payer is a setting, never hard-coded (F7: provide both).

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
- **D-19 The empty-wallet deadlock:** a sponsored refill is paid by the wallet it refills (`SSA/src/Controller/SafeTransactionController.php:510-541`), so the record needs: a low-balance notice that proposes the refill before the wallet runs dry (phase 2 D-13's notice); an outside top-up that always works (anyone sends coin straight to the fee wallet; the steward's fee page shows it); and "send it from your own wallet" (`:512`) as the last resort. The same applies to each Group Safe's approval send after the handover.
- **D-20 Which coin:** the fee wallet pays in the network's own coin; funds hold and show dollars (F12). Until he picks the network (F16), the refill is designed in the network's coin and no swap is built; the outside top-up (D-19) covers the gap.

### Hand-off (CSAFE-04)
- **D-21 NEST-01 and v4 phase 28 text:** one merged proposal in V4-NOTES §1 (not a third version): from p41 D-16's text, drop "enabled at creation" (no module at creation) and "with the threshold the organisers chose" (D-11); keep the single-house clause; add the D-10 order, the read-back list, D-13's readiness rule, D-15's `approveHash` choice (the v4 text names EIP-1271 today), D-16 and D-04.
- **D-22 p39's one-door rule needs one more class:** "an owner change or group approval made under a protected community decision". Today a handover batch or a Group Safe's `approveHash` call is none of p39's housekeeping cases, and on a voted fund it would be refused as moving money; on an approver fund phase 3 D-08 refuses links to non-money decisions. Hand to p39/p44 via BUILD-GUIDANCE §2 and §4. (`DirectPaymentRule` source not on the branch yet; unverified.)

### Claude's Discretion
- How the record lays out the ladder table (one row per step with owners, threshold and who signs).

### Deferred Ideas (OUT OF SCOPE)
CONTEXT.md has no out-of-scope list. Its `<deferred>` section is "Deferred / to research (spikes for build lanes)" and is copied verbatim:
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
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| CSAFE-01 | Community Safe at set-up (F32): home, first owners, threshold, practice/real creation, ARCH-03 | Corrections C1-C3, C8; "ARCH-03 technical check"; relayer facts R1-R6; per-condition table |
| CSAFE-02 | Handover step by step, owner-swap order, end state, nested-signature gap | Safe facts S1-S9; batch derivation; ladder table; corrections C4-C6, C9, C10; pitfalls P1-P6 |
| CSAFE-03 | Adding money easy; fee-wallet refill by a decision | Money-in and refill section; R4, R6; pitfalls P7-P9 |
| CSAFE-04 | NEST-01 / step 28 text ready in `V4-NOTES.md` | Four current texts and the merged proposal below |
</phase_requirements>

## Project Constraints (from CLAUDE.md)

- Config comes from module `config/install` / `config/optional` or `hook_install()`; no `hook_update_N()` for config, no `drush config:set` in `docker/entrypoint.sh`, no `drush deploy` / `config:import`, nothing exported to `config/sync/`. The record's hand-offs must say "module config / fresh deploy", never "run a command on a live site".
- Contrib (`group_treasury`, `safe_smart_accounts`, `safe_governance`, `gas_sponsor`) and the relayer are changed by a release or a patch with a draft issue, not by editing in place. `safe_governance` and `gas_sponsor` are ours but unpublished; `group_treasury` and `safe_smart_accounts` are ours on drupal.org.
- Web3 off is untouched; plain words for members (W1, F13); BUILD-GUIDANCE rules 1-7 apply to every v4 lane. Read-only for this research: one output file, no commit.

## Summary

CONTEXT D-01..D-22 stand. Five facts found in source change what lanes build or what the record must say. **(1) Sponsored sends need registration, and only voting set-up registers.** The relayer refuses `/send/safe-exec` with `safe_not_registered` for any Safe not registered through `POST /groups`; the only caller of `registerGroup` is `SetupRunner::approving` inside voting set-up, and `/send/safe-create` registers nothing. So the Community Safe (and every approver-only fund) has no sponsored send between creation and voting set-up: ladder steps 2 and 3, the second-approver nudge (p38) and a pre-voting fee refill would fall to "send it from your own wallet" (unverified, code reading; spike S16). **(2) The nested-signature gap is wider than the cited lines:** `ownerOnChain()` binds the signer to the caller's own linked wallet before any `v` check, so a Group Safe address can never pass; the fix is a new entry point, not one more branch. **(3) Voting set-up mints the member and proposer role tokens to every current owner** (`SetupPlanner.php:241-248`): at step 4 the organisers would become the community's voters and step 6 does not remove them. **(4) `DirectPaymentRule` source now exists** (P39): the only owner change it recognises is a single call to the fund itself (put to the decision check), and our atomic batch (operation 1) is outside it, as is a Group Safe's `approveHash`; D-22 is confirmed and sharper. **(5) The relayer source is readable** (hub bare repo) and settles most of the relayer flags (R1-R6).

The batch derivation holds on a model of `OwnerManager.sol`: additions first (head insertion), end threshold set before the removals, every organiser removal passes the first-added Group Safe as `prevOwner`, and "keep the old threshold, change last" reverts for 3 organisers handing to 2 groups. Run S4 to confirm; the model is not a run.

**Primary recommendation:** write the record on D-01..D-22 with corrections C1-C14 folded in, state ARCH-03 C as "holds on paper, needs a run, three build prerequisites", make registration without voting (S16) and role-token wearers (S18) explicit ladder prerequisites, and carry S4 and S16-S20 as cards.

## Corrections to CONTEXT (read first)

| # | CONTEXT says | Actual | Evidence | Effect |
|---|--------------|--------|----------|--------|
| C1 | D-15 "Safes we create carry the 1.4.1 compatibility handler (`PredictedAddress.php:17,63`)" | `PredictedAddress` takes the handler as a parameter (`:54`, `:63`). The value comes from the registry: empty slot fills with the canonical handler (`NetworkRegistry.php:169-181`, `'fallbackHandler' => $fill('fallback_handler')`), `ReceiptStatusUpdater.php:878` passes it to the prediction and `:1053-1056` requires it, and the relayer builds its own initializer with `networks.json safeFallbackHandler` (`safeCreate.js:23,39`). Canonical value `0xfd0732Dc9E303f09fCEf3a7388Ad10A83459Ec99` `[VERIFIED: CanonicalDeployments.php:130-133]`; Sepolia yml has `fallback_handler: ''` (`localnodes_web3/config/install/safe_smart_accounts.network.ethereum_sepolia.yml:30`, PRINTED) | `[PRINTED]` as listed | Cite these lines. Both our creation paths give Group Safes the handler (code reading); a linked outside Safe stays unchecked (read-back) |
| C2 | D-07 "an uncreated fund shows nothing (`TreasuryViewBuilder.php:136-176`)" | `setupSection()` shows a "still setting up, balance shows when ready" note to members and a "Finish setting up" alert to organisers; "Nothing here is read from the chain" (docblock `:144-145`) | PRINTED `TreasuryViewBuilder.php:137-176` | Say "no balance, a setup notice, nothing read from chain" |
| C3 | D-07 "sends at once (`:310-312`)" | commit at `:310-311`, `return $this->send($group);` at `:313` | PRINTED | Cite `:310-313` |
| C4 | D-15 "gains a branch" (`SignatureVerifier.php:262-277`) | The `v` branch is `:263-277`; the throw for v = 0 and 1 is `:274-277` `[VERIFIED]` ("`// A v of 0 (contract signature), 1 (approved hash) or anything else.`"). Before it, `ownerOnChain()` throws `NOT_CALLER` unless the posted signer equals the caller's linked address `[VERIFIED: SignatureVerifier.php:216-219]` (`if ($linked === NULL \|\| !Address::equals($linked, $signer)) {`). `verifySafeMessage()` goes through the same check. Keep the ROADMAP string `:262-277` for the citation check | VERIFIED | The fix is a new verify entry point with no caller binding that reads `approvedHashes(owner, hash)` by `eth_call`, plus a way to store "Group Safe X approved hash H" read from chain |
| C5 | D-15 / ladder: `sortedSignatures` unmentioned | It accepts 130-hex (65-byte) entries only, signer `^0x[0-9a-f]{40}$`, `ksort` by signer `[VERIFIED: SafeTransactionController.php:594-606]`. A v = 1 entry (r = owner address, s = 0, v = 01) fits and sorts as Safe wants (`currentOwner > lastOwner`, `Safe.sol:331`); a v = 0 entry with its appended contract-signature tail does not | VERIFIED | Another reason for `approveHash`: no change to signature packing |
| C6 | D-10 step 4 / D-16 | `foreach ($owners as $owner) { $calls[] = ... HatsCodec::mintHat($member_hat, $owner);` and the same for the proposer hat under the proposer rule `[VERIFIED: SetupPlanner.php:241-248]`. The Safe is eligibility and toggle of both hats (`:238-239`, PRINTED) | VERIFIED | At step 4 the organisers become voters. Record: community voting set-up for the Community Safe mints no member hat to owners (an SG change, with D-16), and the step-6 batch mints the member hat to each Group Safe; the read-back lists hat wearers |
| C7 | D-22 "`DirectPaymentRule` source not on the branch yet; unverified" | Source exists in `P39` `src/Payment/DirectPaymentRule.php` (428 lines). `classify()`: `if ($operation !== 0) { return ['kind' => 'other']; }`; a call to the fund itself with the four selectors at exact lengths is `approver_change`, sent to the decision check on every fund `[VERIFIED: DirectPaymentRule.php:242-262]`; a voting module batch is `not_a_payment` only when `isVotingTransaction` | VERIFIED text; behaviour: unverified, code reading | Only a single owner call is recognised as `approver_change`. The step-6 batch (operation 1) is `other`: on a fund that pays by vote it is refused as needing a vote. A Group Safe's call to the Community Safe is `other` too. D-22's new class must cover both. The module path (Reality `execute`) never meets this rule |
| C8 | D-07 "creation route on an unmerged branch (p41 D-07; v4 phase 45 to be planned)" | Phase 45 is researched and planned (`45-CONTEXT` D-01..D-23, `45-RESEARCH`, plans 01, 02, 04, 05 in `p45-fee-wallet-routes`). It adopts `fund-create`, makes the slot per (site, group, network) (D-02), self-binds the site (D-05), keeps every group of the site qualifying (D-06) and fixes `payer_empty` (D-04, D-15) | PRINTED `45-CONTEXT.md` | D-04's relayer half is already planned; the **GT half is still unowned**: `group_treasury_fund_creation` has `'unique keys' => ['group_id' => ['group_id']]` `[PRINTED: group_treasury.install:73-75]` and "keeps a group's slot for ever" (`SponsoredFundCreation.php:405`) |
| C9 | D-12 "fix handed on: fill `host_addresses` at provisioning" | Planned in p41 plan 41-03 task 3 (`HOST_ADDRESSES` env -> `$config['safe_governance.settings']['host_addresses']`, commit 31b7a458); not built. Default is still `host_addresses: []` `[PRINTED: safe_governance.settings.yml:5]` | PRINTED | Note "planned in p41, not built" |
| C10 | D-16 `MembershipQueue::joined` | The file is `safe_governance/modules/safe_governance_group/src/MembershipQueue.php:289` (`private function joined(...)`, queues `add_member`) | PRINTED | Fix the path |
| C11 | D-10 "no Group Safe has to sign during the handover" | Correct, and now a contract fact: `approveHash` starts `require(owners[msg.sender] != address(0), "GS030");` `[VERIFIED: SAFE Safe.sol:343]`, so a Group Safe can approve only after it is an owner | VERIFIED | State it as the reason step 6 is signed by organisers |
| C12 | D-15 "needed only after the handover, as the owners' backstop" | Owner-signed changes after handover (add a group, remove a leaving group, change threshold, mint a hat) can instead run as a passed community decision through the Reality module (the Safe is then the caller of its own `addOwnerWithThreshold`); that the module allows a call to its own avatar is `[ASSUMED]` (S4 extension). The nested path is the backstop | ASSUMED | Ask S4 to show it |
| C13 | Deferred: "relayer source not in this workspace" | Readable at `/home/dev/hub/gas-sponsor-relayer.git` | PRINTED | See R1-R6 |
| C14 | NEST-01 "three texts" | Four: main `v4/REQUIREMENTS.md:99` (old), p41 D-16 (= p41 branch `REQUIREMENTS.md:99`, already rewritten), `V4-NOTES.md` §1, and `v4/ROADMAP.md:851` phase 28 criterion 1 on this branch (carries F32 wording and "enabled at creation or through nested owner signatures") | PRINTED | D-21's merged text must replace all four |

Citations checked and **correct as written:** `GroupTreasuryService.php:89-91` (`throw new \RuntimeException('Group already has a treasury');` at `:91`), `GasSponsorInterface.php:289,308`, `SponsoredFundCreation.php:222-224`, `:405`, `group_treasury.install:73-74`, `PredictedAddress.php:45` (`ZKSYNC_CHAIN_IDS = [324, 300, 232]`), `SafeReader.php:42-47` (NO_CODE throw at `:46-48`), `SetupPlanner.php:31-36`, `group_treasury.module:691` (`$new_threshold = max(1, min($after['threshold'], $remaining));`), `HostPowerCheck.php:182,550`, `GasSponsorInterface.php:72-94,98-99`, `SafeTransactionController.php:510-541` and `:512`, `CanonicalDeployments.php:130`. All PRINTED unless marked.

## Architectural Responsibility Map

| Capability | Primary tier | Secondary | Rationale |
|------------|-------------|-----------|-----------|
| Owners, threshold, module, guard, handler of the Community Safe | Chain (the Safe) | API/Backend reads and refuses | Site never assumes "organiser = owner"; read-back from chain (D-02, D-10) |
| Community Safe creation | Relayer (`/send/safe-create`, fee wallet pays) | `group_treasury` journal (site) | Group-keyed route and slot (R2) |
| Registration and sponsored sends | Relayer (`/groups`, `/send/safe-exec`) | `safe_governance` / `gas_sponsor` (site) | Gate `safe_not_registered` (R3) |
| Group Safe's approval of a Community transaction | Chain (`approveHash`) | Site verifier reads `approvedHashes` | Only an owner may approve (S2) |
| Rules, readiness and protected community decisions | API/Backend (`localnodes_consensus`) | — | By promise (CS6) until enforced by code |
| Fee-wallet balance and refill | API/Backend (steward fee page, notice) | Chain (an ordinary payment) | Refill is a payment through the one door (ARCH-06) |

## Standard Stack

No package is installed or added. **Package Legitimacy Audit: not applicable** (no external package). Sources read: `SAFE` contracts `Safe.sol`, `base/OwnerManager.sol`, `handler/CompatibilityFallbackHandler.sol`, `libraries/MultiSend.sol`, `libraries/MultiSendCallOnly.sol`, `proxies/SafeProxyFactory.sol`; the four `CT` modules; `RELAY` files `src/allowlist.js`, `src/registration.js`, `src/sends/safeExec.js`, `src/sends/safeCreate.js`, `config/networks.json`, README (fund-create). Environment Availability: skipped, nothing is executed (git, curl and python3 only for reading and a pure-text model).

## Facts settled from source

### Relayer (RELAY; all PRINTED; unverified, code reading)

| # | Fact | Evidence |
|---|------|----------|
| R1 | `/send/safe-exec` does not parse `v`: `signatures` must be hex, at least 132 chars, at most `2 + 2*65*32`; the real test is an `eth_call` of the same transaction (`simulation_failed` 409). So v = 1 entries pass if the hash is approved; v = 0 tails fit only under 32 x 65 bytes | `safeExec.js:48-50,130-139` |
| R2 | Refund fields must be zero (`refund_fields_must_be_zero`); the Safe must be registered (`safe_not_registered`); allowlist: `execTransaction` only to registered Safes; delegatecall (`operation` 1) only to the chain's `multiSend`, `multiSendCallOnly`, `createCall`, `signMessageLib`; inner calls unrestricted by target | `safeExec.js:78-82`, `allowlist.js:43,88-91,111-115`, README "POST /send/safe-exec" |
| R3 | Registration: body `{chainId, safe, space, signature}`; `space` only needs `^[a-z0-9][a-z0-9.-]{0,252}$`; accepted if `isValidSignature(digest, signature)` on the Safe returns `0x1626ba7e`, which only a Safe with the compatibility handler answers. A first space is stored; the same space again is `same`; another space replaces it only while no name job started. The relayer never checks a voting space exists | `registration.js:35-50,57-70,83-96`; `CompatibilityFallbackHandler.sol:77-80` |
| R3a | On the site, `registerGroup` is called only in `SetupRunner::approving` (`$sponsor->registerGroup(...)` at `:354`), after owner approvals of the voting record. `fund-create` registers nothing after a creation (no `addGroup` outside `POST /groups`). `sponsoredExecutionAvailable()` also needs `safe_smart_accounts.settings:sponsored_execution` true (set by `localnodes_web3_install`, `localnodes_web3.install:161-167`) | grep `registerGroup(` across `CT` and our modules; `SafeTransactionController.php:487-491` |
| R4 | `/send/safe-create` (fund-create): chain must have `fundCreation: true` (only Sepolia 11155111 does); Safe 1.4.1 only; owners 1-10 distinct; `payer_is_owner` refused; the relayer builds `setup(owners, threshold, 0x0, 0x, fallbackHandler, 0x0, 0, 0x0)` (no module, no payment) and checks the predicted address; slot per (site, group): any other intent for the same group is 409 `slot_taken`; envelope 1-300 s; policy needs `enabled`, this site, an enrolled group | `safeCreate.js:21-41,85-93,180-209,217-220`, README "Sponsored fund creation" |
| R5 | A group-less Safe has no creation route; a Community Safe is created as a group's fund. `safe-exec` is keyed by (chain, Safe), not group, so a registered Community Safe sends like any other | `safeCreate.js:182-184`; `safeExec.js:79` |
| R6 | An empty fee wallet: `payer_empty` 502 `broadcast:false` on creation ("Top up the relayer; the same intent may then be sent again"); p45 D-15 records that on local anvil an empty sender can still get a 202 with a hash never sent, and plans a three-layer fix (unmerged) | README; `45-CONTEXT.md` D-04, D-15 |

### Safe 1.4.1 (SAFE, tag v1.4.1)

| # | Fact | Quote and place |
|---|------|-----------------|
| S1 | v = 1: owner is `r`; allowed if the sender is that owner or the hash was pre-approved | `require(msg.sender == currentOwner \|\| approvedHashes[currentOwner][dataHash] != 0, "GS025");` `[VERIFIED: Safe.sol:321]`. The relayer is the sender, so the shortcut never applies |
| S2 | `approveHash` needs an existing owner; the approval never expires | `require(owners[msg.sender] != address(0), "GS030");` `[VERIFIED: Safe.sol:343]`; "The approved hash stays approved forever. There's no revocation mechanism" `[VERIFIED: Safe.sol:339]` |
| S3 | Owners must be sorted and current: `require(currentOwner > lastOwner && owners[currentOwner] != address(0) && currentOwner != SENTINEL_OWNERS, "GS026");` `[VERIFIED: Safe.sol:331]`, so a removed owner's old approval counts for nothing; signatures must be at least `requiredSignatures * 65` bytes (`:276`, PRINTED) | |
| S4 | v = 0 needs the owner to answer the legacy `isValidSignature(bytes,bytes)`; `keccak256(data) == dataHash` ("GS027", `:287`); the Safe's own handler `isValidSignature(bytes memory _data, bytes memory _signature)` does it (`CompatibilityFallbackHandler.sol:28`) | PRINTED |
| S5 | Head insertion and linked list: `owners[owner] = owners[SENTINEL_OWNERS]; owners[SENTINEL_OWNERS] = owner;` `[VERIFIED: OwnerManager.sol:63-64]` | |
| S6 | `removeOwner`: `require(ownerCount - 1 >= _threshold, "GS201");` ... `require(owners[prevOwner] == owner, "GS205");` ... `if (threshold != _threshold) changeThreshold(_threshold);` `[VERIFIED: OwnerManager.sol:80-89]`; `changeThreshold`: `_threshold <= ownerCount` ("GS201"), `>= 1` ("GS202") (`:119-126`, PRINTED) | |
| S7 | `execTransaction` order: `nonce++;` (`:170`) then `checkSignatures(txHash, txHashData, signatures);` (`:172`) then the guard (`:174-177`), PRINTED. Signatures are checked against the owners and threshold as they stand before the batch runs | |
| S8 | MultiSend: a failed inner call reverts the whole batch (`if eq(success, 0) { revert(0, 0) }`, `MultiSend.sol:62-63`); MultiSendCallOnly allows only operation 0 and is a registered delegatecall target on Sepolia (`networks.json` in `RELAY`); inner calls run as the Safe, so `authorized` passes | PRINTED |
| S9 | CREATE2: `bytes32 salt = keccak256(abi.encodePacked(keccak256(initializer), saltNonce));` (`SafeProxyFactory.sol:54`); `setup(...)` can also pay a receiver from the new Safe's balance: `if (payment > 0) { ... handlePayment(...)` (`Safe.sol:111-115`) and run a `to`/`data` delegatecall (`:109`); our creation sends zeros for all three | PRINTED |

### SSA batch gate (unverified, code reading)

Operation 1 is accepted for a server-built transaction only when the target is a canonical MultiSend or MultiSendCallOnly (`SafeTransaction.php:359`, `SafeTransactionService.php:206`, PRINTED), through `createServerBuilt(..., $batch_kind)`. The step-6 batch is built server-side with kind `multi_send_call_only` (all inner calls are operation 0), signed by the organisers through the existing EOA verifier, sent through the relayer (R2 allows the target).

### Batch derivation (a pure-text model of `OwnerManager.sol:58-126`, scratchpad `ownermodel.py`; not a run)

The model seeds the Safe as the ladder does: created with the first organiser, each further organiser added by `addOwnerWithThreshold` (head insertion, so chain order is newest first: O2, O1), then the threshold set. Cells are the model's results.

| Plan | 2 orgs, T=2 -> 3 groups, end 2 | 3 orgs, T=3 -> 2 groups, end 2 | 1 org, T=1 -> 2 groups, end 1 |
|------|------|------|------|
| A: add each group at the old threshold; `changeThreshold(end)` if different; remove organisers **in chain order**, each with `prevOwner` = the first-added group and threshold = end | ok, [G3,G2,G1] T2 | ok, [G2,G1] T2 | ok |
| A': same, organisers removed in **site order** (O1, O2, ...) | **GS205** (chain is O2, O1) | **GS205** | ok (one organiser) |
| B: end threshold on the last add, passed on every removal | ok | ok | ok |
| C: keep the old threshold on removals, change last | ok | **GS201** (2 owners left < 3) | ok |
| D: remove before add | **GS201** at once | **GS201** | **GS201** |

Rule for the record: organisers are removed in the order the chain lists them (newest added first), and `prevOwner` of each is the group added first (it points at the first organiser after head insertion); derive every value by replaying the batch on the owner list read from chain at signing time, never from the site's organiser order. The batch is atomic, so a wrong value reverts everything, not half.

## ARCH-03 technical check (working assumption C)

| Question | Result | Tag |
|----------|--------|-----|
| Does the address commit to owners, threshold, handler, payment and salt, so only the committed set-up can be created there? | Yes: initializer hash is in the salt (`SafeProxyFactory.sol:54`); PHP and relayer compute it the same way (`PredictedAddress.php:19`; `safeCreate.js:49-52`) | contract source `[PRINTED: SafeProxyFactory.sol:54]`; the match of deployed bytecode to the tag is `[ASSUMED]` |
| Is money sent before creation safe? | On paper yes, on chains with the canonical factory and singleton (same address across chains using the same singleton type; mainnet uses the L1 singleton, every other chain the L2 one: `L1_SINGLETON_CHAIN_IDS = [1]`, `CanonicalDeployments.php:68`, PRINTED); anyone may create it, but only with the committed initializer | unverified, code reading; **spike S19** |
| Does today's code support it? | No: `start()` is test-network only and sends at once; the reader refuses an address with no code (`SafeReader.php:46`); relayer `fundCreation` exists only on Sepolia and p45 D-07 adds a guard test that no non-test network may carry it | PRINTED |
| What C needs | (1) GT release: a "fix the address now, create later" journal state and a per-network slot; (2) a reader that shows money at a not-yet-created address; (3) a relayer network entry for the real network, which p45's guard forbids until F16 is answered; plus the creation fee comes from the community's fee account at first use (C moves the first fee, it does not remove it). The frozen initializer (owners, threshold, handler, salt) must be exportable from "How this works", or money at an uncreated address cannot be recovered if the site is lost | unverified, code reading |
| Variant seen: the new Safe pays its own creation fee at `setup` (`Safe.sol:111-115`) | Possible at contract level, committed in the address; the relayer sends zeros and "refuses fee refunds" (`GasSponsorInterface.php:98-99`); an alternative answer to ARCH-03 for the owner, not recommended now | PRINTED |
| What changes under A or B | A: organiser's own wallet deploys through the browser path that p41 D-05a closes for the community group; those route requirements are reopened for the real network only, and the organiser needs coin. B: same creation route as practice, the host funds the fee wallet per pilot (spending, H4, his), no new site code beyond a real-network relayer entry | |

ARCH-03 is not yet answered; C stays the working assumption with the three prerequisites; only the real-network path changes under A or B (D-09).

## Ladder (recommended table for the record; example: 2 organisers, 3 groups, end 2 of 3; owners in chain order, newest first)

Column order is fixed because the check parses it: `| Ln | what happens | owners after | count | threshold | who signs | enforced by |`. Step 3 and 5 have no chain action and are "promise" (CS6); step 7 is code.

| Ln | what happens | owners after | count | threshold | who signs | enforced by |
|----|--------------|--------------|-------|-----------|-----------|-------------|
| L1 | Created (set-up, or first use under C) | O1 | 1 | 1 | nobody: the fee account sends the creation | chain |
| L2 | Second approver added, `addOwnerWithThreshold(O2, 2)`; chain order is now newest first | O2, O1 | 2 | 2 | O1 (1 of 1 before) | chain |
| L3 | Community adopts its rules (incl. rule-change rule) | O2, O1 | 2 | 2 | no signature: a community decision | promise |
| L4 | Voting set up in one batch (module; role tokens to nobody, per C6) | O2, O1 | 2 | 2 | O1 and O2 | chain |
| L5 | Each group's own decision to join, then a protected community decision admits it | O2, O1 | 2 | 2 | no signature: decisions | promise |
| L6 | One batch: add G1-G3, remove the organisers in chain order (O2, then O1), mint the member role token to G1-G3 | Group Safes only | 3 | 2 | O1 and O2 (counted before the batch runs) | chain |
| L6.1 | in-batch: add G1 (threshold stays 2) | G1, O2, O1 | 3 | 2 | within L6 | chain |
| L6.2 | in-batch: add G2 | G2, G1, O2, O1 | 4 | 2 | within L6 | chain |
| L6.3 | in-batch: add G3 | G3, G2, G1, O2, O1 | 5 | 2 | within L6 | chain |
| L6.4 | in-batch: remove O2 (prev G1, threshold 2) | G3, G2, G1, O1 | 4 | 2 | within L6 | chain |
| L6.5 | in-batch: remove O1 (prev G1, threshold 2) | G3, G2, G1 | 3 | 2 | within L6 | chain |
| L7 | Read-back of owners, threshold, modules, guard, handler, role-token wearers; fail loudly | Group Safes only | 3 | 2 | nobody: the site reads the chain | code |

Readiness addition (proposal, flagged for the lead): a group is ready (D-13) only after it has shown it can act, because a nested owner multiplies lock-out risk (CS2): its own fund exists, was created by us, is registered with the fee service (R3a), and has sent one action of its own (a no-op through its approvers, or a passed vote's execution). A Group Safe cannot prove the Community-side path before it is an owner (C11).

## What changes for the v4 lanes (tonight; unverified, code reading unless marked)

| Lane | Finding | Action |
|------|---------|--------|
| p41 (community fund step) | Community Safe has no sponsored send until registered (R3a) | Do not promise sponsored sends of the Community Safe, steps "add a second approver" included, until S16 settles; keep the read-back (handler, modules empty, guard zero) |
| p45 (relayer routes) | Slot per (site, group, network) matches D-04's relayer half; GT journal still one slot per group; `payer_empty` fix covers creation | Hand the GT journal change to a `group_treasury` release (unowned); ask whether the balance check also covers `safe-exec` (S17) |
| p39 (one door) | `DirectPaymentRule` has no class for a batch of owner changes or a Group Safe's `approveHash` | Add "owner change or group approval under a protected community decision" (D-22); one-at-a-time owner calls are already recognised as `approver_change` |
| p38 (second-approver nudge) | Adding an approver to a fund that is not registered cannot be sponsored (R3a) | The nudge must not say the fee is covered until S16 |
| p42 | Fee-wallet address is on the steward fee page (`SponsorStatus::$address`, `SponsorStatus.php:46`); balance via `balanceWei()` (`:167`) | Refill target = that address; nothing to build |

## Money in and the fee wallet (CSAFE-03 inputs)

- **Refill** is an ordinary payment from the Community Safe to the address of `SponsorStatus::$address`, in the network's coin (D-20); the community's decision states the amount in that coin so the p44 spent total can count it (phase 3 D-08 keys the link by asset). The Community Safe must hold that coin: the Add-money page deals in dollars, so a fund with only dollars cannot refill; the notice then says so and points to the outside top-up (D-19). Unverified, code reading.
- **Empty-wallet deadlock:** a sponsored send is paid by the wallet it refills; keep D-19's exits (early notice, outside top-up to the fee wallet), otherwise the action waits; **struck 11-24:** the own-wallet exit (`SafeTransactionController.php:512`) conflicts with F1 (11-03), members never pay network fees or need test coins; the site sponsors them (his words, paraphrased: a user-experience hurdle that members should not have to deal with) and is reported as a conflict, not designed (D-19 as amended). A reached spend cap (429 `cap_reached`, with `until`) is not a balance problem: the notice must tell the two apart (the status carries both: `SponsorStatus` balances and windows).
- Draft member wording (starting points; the final words are shown to the owner as a mockup, H6):

<!-- member wording start -->
> Add money to your community's fund. Enter an amount in dollars and follow the steps.
> The community's fee account is running low. Propose a top-up so payments keep going through.
> This fund holds no coin for fees. Ask someone to send money straight to the fee account, or pay with your own account.
<!-- member wording end -->

<!-- how this works start -->
> The fee account is a separate account that pays the cost of each action. The fund's account ID and the fee account's ID are shown here.
<!-- how this works end -->

## Pitfalls (new, beside CS1-CS6)

| # | Pitfall | Warning sign | Handling |
|---|---------|--------------|----------|
| P1 | No sponsored send before registration (R3a) | A step "sent for free" on a never-registered Safe returns `safe_not_registered` | S16; until then the record says "sponsored from voting set-up on" and lists steps 2-3 as own-account |
| P2 | Role tokens minted to organisers (C6) | Read-back shows owners right but wearers include an organiser | S18; wearers in the read-back |
| P3 | Approved hash cannot be revoked (S2) | An unexecuted approved transaction lingers after a group changes its mind | Consume the nonce with a no-op (the site already has the filler no-op, `DirectPaymentRule.php:254-255`) |
| P4 | Wrong plan shape (table above) | A batch with the old threshold on removals, or removals first | Plan A or B only; replay on chain order |
| P5 | Later owner-signed site flows reject Group Safes (C4: also `verifySafeMessage`) | A re-run of voting set-up on the Community Safe after handover | Routine changes by community decision through the module (C12, S4 extension); nested path is the backstop |
| P6 | Linked outside Safe (guild) may lack the handler or be Safe 1.3.0 | Read-back handler slot empty | `approveHash` needs no handler (v = 1); read-back checks the handler anyway; other versions unverified |
| P7 | Creation with more than 10 owners refused (relayer `MAX_OWNERS = 10`, `safeCreate.js:87`; GT `SponsoredFundCreation.php:125`) | 11 organisers at set-up | Create with up to 10; add the rest after creation |
| P8 | A slot is per group for ever (C8) | Practice site moving to real money | GT slot per group and network (D-04) |
| P9 | The frozen initializer is lost with the site (ARCH-03 C) | Money at an uncreated address, no record | Exportable in "How this works" |

## Register quotes (read from `.planning/RULINGS-REGISTER.md` this session; date = the register's date column)

Paste as `ID (MM-DD)`. "His words" is column 3, paraphrased; cells that are the lead's rule or a note, not his words, are shown as the register shows them and must not be quoted as his (F12, F13, F16, F20, W1). H4's date cell reads `11-13, 11-20`; write `H4 (11-13)`. F20 is the lead's rule, narrowed by W21 (11-24) to literal guarantees. F32 is ruled; call it ruled, never undecided. Register wording of F5 contains "open" (V4 strips it).

| ID | date | column 3, paraphrased (what he said unless it is a lead's note) | what it rules |
|---|---|---|---|
| F32 | 11-24 | Lead proposed it; he said it sounds good to him. His own lead-in: he asked whether a site Community Safe is probably a dependency, and he recalled that they had discussed that setting up a fresh site would require progressive incremental decentralization from the first organizer to the community | Community Safe at set-up, organisers first owners, hand over later; money in easy |
| F1 | 11-03 | a user-experience hurdle that members should not have to deal with | members never pay fees |
| F2 | 11-11 | the community pays, since the host cannot afford to sponsor communities | the community, not the host, funds the fee wallet |
| F4 | 11-11 | it is good practice for groups to practise the flow on a testnet Safe before the real thing, maybe with a tour walkthrough | practice first, then real |
| F5 | 11-11 | (withheld from the public copy) | (withheld from the public copy: legal stance) |
| F6 | 11-11 | bound to whatever networks Safe supports and, probably more important and more limiting, the networks WaaP supports | real networks bounded by Safe and the sign-in wallet |
| F7 | 11-11 | he thought both possibilities may be wanted | who pays a real fund: organiser or community decision; provide both |
| F8 | 11-12 | it would be just the organizer at first, and they may add another person; he asked why it was presented as a static number | approvers start with the organiser alone, not a fixed 2 of 3 |
| F11 | 11-12 | he agreed | nudge to name a second approver, not a block |
| F12 | 11-20 | (relayed by the lead as his rule) | practice money shown in dollars (lead's rule) |
| F13 | 11-07 | (adopted the "birthday party" north star) | no wallet, gas, network or token words on member screens |
| F16 | 11-04 | (his rule) | network-agnostic; no mainnet entries until he picks |
| X5 | 11-12 | a group's Safe is on chain so it can take that; he asked whether migrating to other networks or communities could be supported, and was enthusiastic about panarchy | a leaving house keeps its fund |
| G6 | 11-12 | he agreed with the rest of the reasoning, and liked that groups can nest inside groups at every level | a single house is a valid site |
| H4 | 11-13, 11-20 | he asked not to be made the bottleneck | spending and real money stay his |
| F20 | 11-20 | lead (from the launch-gate todo; a wording rule about truth, within his rules) | wording rule, narrowed by W21 to literal guarantees (lead's) |
| W1 | 11-20 | (refused the wallet label; memory note) | plain words; technical facts only in a closed disclosure |

## NEST-01 and step 28: merged proposal (D-21; the planner places it in `V4-NOTES.md`)

Four current texts: (1) `.planning/workstreams/v4/REQUIREMENTS.md:99` on this branch, old; (2) p41 D-16 = p41 branch `REQUIREMENTS.md:99`, rewritten; (3) `V4-NOTES.md` §1; (4) `v4/ROADMAP.md:851` phase 28 criterion 1. Keep from (2) the single-house clause; drop "enabled at creation" and "with the threshold the organisers chose".

> **NEST-01**: A community Safe is created during site set-up as the fund of the site's everyone-group, with the organisers' sign-in wallets as its first owners and a threshold the organisers choose; the host, the fee wallet and any deployer are never owners at any step. It is handed to the Group Safes in this order: (1) a second approver is added; (2) the community adopts its rules; (3) community voting, with a Reality module of its own, is set up while the organisers still own it, because creation carries no module; (4) at least two groups have funds and each has decided, under its own rule-change rule, to join, and a protected community decision admits each; (5) one atomic batch signed by the organisers adds every admitted Group Safe, sets the end threshold by a community decision against the Group Safes that can actually act (never "all of them"), removes every organiser (additions before removals, never one owner at a time) and gives the community role tokens to the Group Safes only; (6) a read-back of owners, threshold, modules, guard, fallback handler and role-token wearers that fails loudly on anything else. A group is ready to join when its own fund exists and we created it, its own decision says it joins, a protected community decision admits it, and it has shown it can act. At the end the Group Safes are the owners, no organiser wallet, role token or other temporary owner remains, and the host is never an owner at any step. A Group Safe acts as an owner by approving the Community Safe's transaction hash on chain (`approveHash`, signature type v = 1: no fallback handler and no off-chain signature collection); contract signatures (v = 0, EIP-1271) are kept for people co-signing in Safe's own app. On a site whose everyone-group is its only group (a single house) the organisers' Safe is the end state and there is no handover. A site that moves from practice to real money keeps its community (the creation slot is per group and network).

> **Phase 28, success criterion 1**: The community Safe created at site set-up (ruling F32; creation is Phase 41) is handed over to the Group Safes in the NEST-01 order: at the end, on Sepolia, the Group Safes are its owners with the threshold a community decision set, it has its own Reality module (set up while the organisers still owned it), no organiser wallet, role token or other temporary owner remains, and the host is never an owner. Group Safes sign as owners by `approveHash`.

## Paper test (draft rows for record section 9.1; labels fixed for the check)

| group | set-up | handover | what the walk found |
|-------|--------|----------|---------------------|
| co-op house | Co-op's organisers own the community fund; houses are groups | Each funded house joins by its own decision; owners are public on chain, note shown (ARCH-08 not yet answered) | Houses are private; join is the house's choice |
| co-op house, web3-off | No Community Safe, no fee account, no step; fund rows read "not available on this site" | None | Decisions still work through the site's record |
| market vendor | Market organisers own the community fund | Many one-approver groups: end threshold set against live signers (D-11), not group count | One live signer per group is the lock-out risk (CS2) |
| market vendor, web3-off | As above, nothing appears | None | None |
| maker space studio | Studio is a group under the community | A private studio may decline to join; its fund stays its own (G6) | A group without a fund is not an owner: see question 2 at the end |
| maker space studio, web3-off | As above | None | None |
| meetup chapter | Chapter organisers rotate | Chapter's fund is created by us before joining; its approvers change by its own decisions | A chapter whose approvers vanish must not stall the community: D-14 |
| meetup chapter, web3-off | As above | None | None |
| online guild | Guild may be an outside group with its own fund | Linked outside Safe: handler checked by read-back | `approveHash` works without a handler; version unverified |
| online guild, web3-off | As above | None | None |
| giving project | Often the only group: its fund is the Community Safe | Nothing to hand over while alone (CS5) | Heaviest user of money in and refill by decision |
| giving project, web3-off | As above | None | None |
| single group | The one group (a single house, G6) is the everyone-group; its fund is the Community Safe | Nothing to hand over; when a second group arrives the house's money stays its own (D-05) | Same marker moves only by an organiser action a house decision approves |
| single group, web3-off | As above, nothing appears | None | Fund rows read "not available on this site" |

## Spike cards (build lanes; no run was made here)

### Spike S4 (funds and voting lane; fork or test network, test money only)
- **Must show**: a relayer-created Group Safe that owns the Community Safe calls `approveHash`; `execTransaction` with v = 1 entries sorted by owner passes through `/send/safe-exec`; a non-owner `approveHash` reverts GS030; the L6 batch (plans A and B) lands through MultiSendCallOnly with `prevOwner` replayed from chain with organisers in chain order (site order reverts GS205); plan C on 3 organisers to 2 groups reverts; a passed community decision through the module adds and removes an owner (C12).
- **Pass**: owners, threshold, modules, guard and handler read back as the ladder says; PHP reads `approvedHashes(owner, hash)` by `eth_call`.
- **Fail**: any revert in plan A or B, an approval counted for a removed owner, or the module refusing a self-call.
- **Lane**: funds and voting lane (fork test), with the verifier change as a separate `safe_smart_accounts` release item and a security review.
- **Record**: result and the transaction receipts in the lane's summary; this record's row C12 updated.

### Spike S16 (relayer lane p45 or funds lane; relayer unit test plus fork)
- **Must show**: a Safe created by `/send/safe-create` and never registered gets 403 `safe_not_registered` on `/send/safe-exec`; registering it with a future voting name and the owners' message signature makes the send pass; voting set-up later registering the same name answers `same`.
- **Pass**: sponsored second-approver send for an approver-only Community Safe.
- **Fail**: registration refused without a voting space, or voting set-up refused afterwards.
- **Lane**: p45 (relayer) with `safe_governance` for the site-side registration step.
- **Record**: the chosen option (register at creation, or reorder so voting set-up comes first) in the record and `V4-NOTES.md`.

### Spike S17 (p45 relayer)
- **Must show**: `/send/safe-exec` from a zero-balance fee wallet answers retryable, nothing reserved; a refill payment from the Community Safe succeeds while the wallet is low but not empty; an outside top-up restores it.
- **Pass**: no 202 with a hash never sent; plain refusal reason.
- **Fail**: 202 with an unsent hash or an open reservation.
- **Lane**: p45.
- **Record**: whether p45 D-15's balance check covers `safe-exec`.

### Spike S18 (funds and voting lane; SG change)
- **Must show**: community voting set-up for the Community Safe mints no member or proposer role token to owners; the L6 batch mints the member token to each Group Safe; the organisers hold none; read-back lists wearers. Hats calls other than the mint at `SetupPlanner.php:242` are `[ASSUMED]` and must be taken from the Hats source.
- **Pass**: organisers cannot vote after L7.
- **Fail**: an organiser still wears a token, or a Group Safe cannot wear one.
- **Lane**: funds and voting lane.
- **Record**: the SG change handed to v4 phase 28 (D-16).

### Spike S19 (funds lane; fork)
- **Must show**: coin and a test token sent to the predicted address before creation are intact after `/send/safe-create`; the reader shows them as "waiting" before; the same address on a second test network; canonical factory, singleton and handler present on each candidate network.
- **Pass**: balances equal before and after; same address where the same singleton type is used.
- **Fail**: any missing contract or address mismatch.
- **Lane**: funds lane, after F16 names a network.
- **Record**: per-network table (the ARCH-03 answer's technical half).

### Spike S20 (funds lane; fork)
- **Must show**: `approveHash` and read-back against a linked outside Safe with no handler and one at Safe 1.3.0.
- **Pass**: v = 1 works on both; read-back flags the missing handler.
- **Fail**: a Group Safe that cannot approve is admitted.
- **Lane**: funds lane.
- **Record**: the readiness rule for outside Safes.

## Assumptions Log

| # | Claim | Section | Risk if wrong |
|---|-------|---------|---------------|
| A1 | The module can call its own avatar's `addOwnerWithThreshold` (owner change by passed vote) | C12, P5 | After handover every owner change needs nested `approveHash` |
| A2 | Hats revoke and mint calls beyond `SetupPlanner.php:242` | S18 | Role-token step needs rework |
| A3 | Deployed Safe contracts equal tag `v1.4.1`; `approveHash` exists in 1.3.0 | S1-S9, P6 | Read-back and S20 outcomes change |
| A4 | The pinned relayer image behaves as `main` / `fund-create` source | R1-R6 | Gate and route facts differ |
| A5 | `P39` is the code p39 will merge (outside git, moving) | C7 | D-22 wording changes |
| A6 | Registration without voting is acceptable to the fee service (R3) | P1 | Reorder steps instead |

## Open Questions

1. **How is the Community Safe registered before voting?** Know: R3 accepts any valid name; only voting set-up registers. Unclear: site-side step. Recommend: register at creation with the future name (S16); else reorder so voting set-up is step 2.
2. **Do groups without a fund have a say in community votes?** Know: owners are Group Safes only (D-16). Unclear: how a fundless group's say counts (phase 3 decisions without a fund). Recommend: the record says fundless groups take part through the site's consensus record and are not owners; the chief confirms.
3. **ARCH-08 (owners are public on chain)** is not yet answered; D-13 keeps "no group is refused on this ground" until it is.
4. **Is `host_addresses` filled on sign-up sites at runtime?** Planned in p41 41-03; not built.

## Validation Architecture

Deliverables are documents; validation is repo-root shell. `REC` = `.planning/workstreams/architecture/phases/04-community-safe-handover-ladder-and-fee-wallet/04-DECISION-RECORD.md`. Fixed strings: rulings as `ID (MM-DD)` dated from the register by V1 (H4 accepts either of its two dates); his own words from column 3 quoted verbatim (V1b skips the lead's rules and notes); rows `| <group> |` and `| <group>, web3-off |` between headings `### 9.1 ` and `### 9.2 ` for the six groups plus `single group`; ladder rows `| L1 |` to `| L7 |` and in-batch `| L6.n |` in the table's fixed column order; marked wording blocks; headings `### Spike S4`, `S16`-`S20` with five field lines; a final `## Files written`. ARCH-03, ARCH-07 and ARCH-08 are not yet answered, so any line naming them says so (V4b is strict, as in phase 3: write `ARCH-03 (not yet answered)` at every mention in the record, including lines that quote CONTEXT). The script ran clean on a synthetic good record built from the register (only `V6 NOTES MISSING`, the Wave 0 gap) and caught all 17 planted cases (wrong date, changed words, missing web3-off row, missing CSAFE id, F32 called open, ARCH-03 unqualified, wallet word in member wording, guarantee word in the disclosure, threshold above count, organiser in the last step, no signer, host as owner mid-ladder, no enforcer, missing spike card, missing citation, out-of-lane file, and a legitimate F5 line that must not fire): `selftest: caught 17 of 17`. That proves the checks, not the record.

### Test Framework
| Property | Value |
|----------|-------|
| Framework | bash (`grep`, `awk`, `perl`, `git`) |
| Config file | none; Wave 0 writes `04-checks.sh` from the block below |
| Quick run command | `bash 04-checks.sh quick` (V1, V1b, V2, V3, V4, V4b, V9) |
| Full suite command | `bash 04-checks.sh all`; `bash 04-checks.sh selftest` |

### Phase Requirements to Test Map
| Req ID | Behaviour | Test type | Automated command | File exists? |
|--------|-----------|-----------|-------------------|--------------|
| CSAFE-01..04 | each id referenced | doc | V3 | Wave 0 (record) |
| CSAFE-01 | six groups, single group, web3-off rows | doc | V2 | Wave 0 |
| CSAFE-02 | ladder: count, threshold <= count, signer, enforcer on every row; host or fee wallet as owner on none; last row without organiser | doc | V8 | Wave 0 |
| CSAFE-02 | citations present | doc | V11 | Wave 0 |
| CSAFE-03 | member wording has no wallet jargon or guarantee word | doc | V9 | Wave 0 |
| CSAFE-04 | notes carry NEST-01 text, S16 | doc | V6 | no (Wave 0 gap) |
| all | rulings dated and quoted from the register; F32 never open | doc | V1, V1b, V4, V12 | Wave 0 |
| all | nothing outside the lane, v4 files untouched (base `da95853d`) | repo | V5 | yes |
| spikes | cards carry five fields | doc | V7 | Wave 0 |

### Sampling Rate
- Per task commit: `quick` once the record exists, V5 always. Per wave merge: `all`. Phase gate: `all` and `selftest` green, then a read-through that each quote equals the register and no tag is stronger than here.

### Wave 0 Gaps
- [ ] `04-DECISION-RECORD.md` with the fixed row labels and `## Files written`
- [ ] `04-checks.sh` (block below)
- [ ] `V4-NOTES.md` (merged NEST-01, S4, S16-S20, hand-offs) and `BUILD-GUIDANCE-1124.md` §2 and §4 (D-22 class, registration gate, S16): V6

```bash
# 04-checks.sh (Wave 0 writes this; tested against a synthetic good record, all planted cases caught)
#!/usr/bin/env bash
# Phase 4 checks. Usage: bash 04-checks.sh [quick|all|selftest]. Run from the repo root.
# REC and REG may be overridden by the environment (selftest does).
P=.planning/workstreams/architecture
REC=${REC:-$P/phases/04-community-safe-handover-ladder-and-fee-wallet/04-DECISION-RECORD.md}
REG=${REG:-.planning/RULINGS-REGISTER.md}
BASE=${BASE:-da95853d}
IDS="F32 F1 F2 F4 F5 F6 F7 F8 F11 F12 F13 F16 X5 G6 H4 F20 W1"
v1() { for id in $IDS; do
  d=$(grep -E "^\| *$id *\|" "$REG" | head -1 | awk -F'|' '{gsub(/ /,"",$5); print $5}')
  [ -n "$d" ] || { echo "NO REGISTER ROW $id"; continue; }
  ok=0; for one in ${d//,/ }; do grep -qE "\b$id \($one\)" "$REC" && ok=1; done   # H4 has two dates; either one is accepted
  [ $ok = 1 ] || echo "V1 MISSING $id ($d)"; done; }
v1b() { for id in $IDS; do   # the words column is quoted verbatim
  w=$(grep -E "^\| *$id *\|" "$REG" | head -1 | awk -F'|' '{gsub(/^ +| +$/,"",$4); print $4}')
  case "$w" in ""|"("*|lead*) continue;; esac   # a lead's rule or a note, not his words: not checked
  grep -qF -- "$w" "$REC" || echo "V1b WORDS NOT VERBATIM $id"; done; }
v2() { for g in "co-op house" "market vendor" "maker space studio" "meetup chapter" "online guild" "giving project" "single group"; do
  a=$(sed -n '/^### 9.1 /,/^### 9.2 /p' "$REC" | grep -c "^| $g |"); b=$(sed -n '/^### 9.1 /,/^### 9.2 /p' "$REC" | grep -c "^| $g, web3-off |")
  { [ "$a" -ge 1 ] && [ "$b" -ge 1 ]; } || echo "V2 MISSING $g ($a/$b)"; done; }
v3() { for r in CSAFE-01 CSAFE-02 CSAFE-03 CSAFE-04; do grep -q "$r" "$REC" || echo "V3 MISSING $r"; done; }
v4() { perl -pe 's/Open Social//gi; s/feel open to communicate//g; s/while open//gi; s/withheld from the public copy//g; s/decided, not open//g' "$REC" | grep -nE '\b(F32|F1|F2|F4|F5|F6|F7|F8|F11|F12|F13|F16|X5|G6|H4)\b' | grep -niE '\bopen\b' | sed 's/^/V4 OPEN /'
  grep -nE '\b(ARCH-03|ARCH-07|ARCH-08)\b' "$REC" | grep -v 'not yet answered' | sed 's/^/V4b UNANSWERED /'; }
v5() { git diff --name-only "$BASE" | grep -v '^\.planning/workstreams/architecture/' | sed 's/^/V5 OUT OF LANE /'
  git status --porcelain | grep -v '^.. \.planning/workstreams/architecture/' | grep -v '^?? \.planning/workstreams/v4/\.verification-ledger\.json$' | sed 's/^/V5 DIRTY /'
  git diff --name-only "$BASE" | grep '^\.planning/workstreams/v4/' | sed 's/^/V5 V4 TOUCHED /'; }
v6() { { grep -q 'approveHash' $P/V4-NOTES.md && grep -q 'one atomic batch' $P/V4-NOTES.md && grep -q 'S16' $P/BUILD-GUIDANCE-1124.md && echo "notes ok"; } || echo "V6 NOTES MISSING"; }
v7() { for s in S4 S16 S17 S18 S19 S20; do
  n=$(sed -n "/^### Spike $s\b/,/^### /p" "$REC" | grep -cE '^- \*\*(Must show|Pass|Fail|Lane|Record)\*\*')
  [ "$n" -ge 5 ] || echo "V7 CARD $s HAS $n/5 FIELDS"; done; }
v8() { rows=$(grep -E '^\| L[0-9]+(\.[0-9]+)? \|' "$REC")
  for n in 1 2 3 4 5 6 7; do echo "$rows" | grep -qE "^\| L$n \|" || echo "V8 MISSING STEP L$n"; done
  echo "$rows" | awk -F'|' '{gsub(/ /,"",$2); c=$5+0; t=$6+0; if ($5 !~ /^ *[0-9]+ *$/ || $6 !~ /^ *[0-9]+ *$/) print "V8 NOT NUMERIC " $2; else if (t<1 || t>c) print "V8 THRESHOLD " t " ABOVE COUNT " c " AT " $2; w=$7; gsub(/ /,"",w); if (w=="" || w=="-") print "V8 NO SIGNER AT " $2; e=$8; if (e !~ /code|chain|promise/) print "V8 NO ENFORCER AT " $2}'
  echo "$rows" | awk -F'|' '{o=tolower($4); if (o ~ /(^|[^a-z])(host|deployer|fee wallet)([^a-z]|$)/) print "V8 HOST/FEE WALLET/DEPLOYER AS OWNER AT " $2}'
  echo "$rows" | grep -E '^\| L7 \|' | awk -F'|' '{o=tolower($4); if (o ~ /organi[sz]er|host|deployer|fee wallet/ || o !~ /group safe/) print "V8 LAST STEP OWNERS: " $4}'; }
v9() { awk '/^<!-- member wording start -->$/{m=1;next} /^<!-- member wording end -->$/{m=0;next} /^<!-- how this works start -->$/{h=1;next} /^<!-- how this works end -->$/{h=0;next}
  (m||h) && /^> /{ l=tolower($0)
    if (l ~ /(^|[^a-z])(can only|cannot|can not|can.t|enforce|enforced|enforces|guarantee|guaranteed|guarantees)([^a-z]|$)/) print "V9 WORDING line " NR ": " $0
    if (m) { if (l ~ /(^|[^a-z])(siwe|multisig|sepolia|wallet|wallets|seed phrase|gas|blockchain|on-chain|on chain|chain|token|tokens|crypto|ethereum|usdc|signer|signers|transaction|transactions|zodiac|network|hash)([^a-z]|$)/ || $0 ~ /(^|[^A-Za-z])(Safe|Snapshot|Reality)([^A-Za-z]|$)/) print "V9 WORDING-PLAIN line " NR ": " $0 } }' "$REC"; }
v10() { sed -n '/^## Files written/,$p' "$REC" | grep -E '^- ' | grep -vE '^- `?\.planning/workstreams/architecture/' | sed 's/^/V10 OUT OF LANE /'
  grep -q '^## Files written' "$REC" || echo "V10 NO Files written"; }
v11() { for s in 'SignatureVerifier.php:262-277' 'OwnerManager.sol:63-64' 'Safe.sol:321' 'Safe.sol:343' 'safeExec.js' 'registration.js' 'SetupRunner.php:354' 'SetupPlanner.php:241-248' 'DirectPaymentRule' 'safeCreate.js' 'approveHash' 'prevOwner' 'safe_not_registered'; do grep -qF -- "$s" "$REC" || echo "V11 CITATION MISSING $s"; done; }
v12() { grep -nE '\bF32\b' "$REC" | grep -iE 'F32[^|]{0,40}(is|was|stays) (still )?open' | sed 's/^/V12 /'; }
quick() { v1; v1b; v2; v3; v4; v9; }
all() { quick; v5; v6; v7; v8; v10; v11; v12; }
selftest() { T=$(mktemp -d); trap 'rm -rf "$T"' RETURN; caught=0; total=0
  good=$REC; export REC
  plant() { total=$((total+1)); cp "$good" "$T/r.md"; eval "$2" ; out=$(REC="$T/r.md" bash "$0" "$3" 2>&1 | grep -c "^$4"); [ "$out" -ge 1 ] && caught=$((caught+1)) || echo "NOT CAUGHT: $1"; }
  plant "wrong date"        "sed -i 's/F32 (11-24)/F32 (11-23)/g' $T/r.md" quick V1
  plant "words not verbatim" "sed -i 's/practice the flow/do the flow/' $T/r.md" quick V1b
  plant "no web3-off row"   "sed -i '/^| online guild, web3-off |/d' $T/r.md" quick V2
  plant "missing CSAFE-03"  "sed -i 's/CSAFE-03/CSAFE-0x/g' $T/r.md" quick V3
  plant "F32 called open"   "echo 'F32 is still open.' >> $T/r.md" quick V4
  plant "ARCH-03 unqualified" "echo 'ARCH-03 decides it.' >> $T/r.md" quick V4b
  plant "jargon in member wording" "printf '<!-- member wording start -->\n> Send it from your wallet.\n<!-- member wording end -->\n' >> $T/r.md" quick V9
  plant "guarantee word"    "printf '<!-- how this works start -->\n> Only owners can only move it.\n<!-- how this works end -->\n' >> $T/r.md" quick V9
  setf() { awk -F'|' -v OFS='|' -v r="$1" -v f="$2" -v v="$3" '$2 ~ "^ "r" $" {$f=v} {print}' "$T/r.md" > "$T/r2.md" && mv "$T/r2.md" "$T/r.md"; }   # set field f of ladder row r
  plant "threshold above count" "setf L3 6 ' 9 '" all V8
  plant "organiser in last step" "setf L7 4 ' Group Safes and one organiser '" all V8
  plant "no signer"         "setf L4 7 '  '" all V8
  plant "host as owner mid-ladder" "setf L4 4 ' O1, O2 and the host '" all V8
  plant "no enforcer"       "setf L5 8 ' none '" all V8
  plant "missing spike card" "sed -i 's/^### Spike S17/### Spike X17/' $T/r.md" all V7
  plant "missing citation"  "sed -i 's/Safe.sol:321/Safe.sol:999/' $T/r.md" all V11
  plant "out-of-lane file"  "printf '## Files written\n- html/foo.php\n' >> $T/r.md" all V10
  total=$((total+1)); cp "$good" "$T/r.md"; echo 'F5 (11-11) (withheld from the public copy).' >> "$T/r.md"
  [ "$(REC="$T/r.md" bash "$0" quick 2>&1 | grep -c '^V4')" = 0 ] && caught=$((caught+1)) || echo "FALSE ALARM: legitimate F5 line"
  echo "selftest: caught $caught of $total"; }
case "${1:-quick}" in quick) quick;; all) all;; selftest) selftest;; *) $1;; esac
```

## Security Domain

| ASVS category | Applies | Standard control |
|---------------|---------|------------------|
| V2 Authentication | no change | existing sign-in; organisers need a sign-in wallet to be owners |
| V3 Session | no | — |
| V4 Access control | yes | owners read from chain, never "organiser = owner"; host, fee wallet, deployer never owners (read-back each owner change; `payer_is_owner` in the relayer) |
| V5 Input validation | yes | owner list, threshold, salt validated before any send (`SponsoredFundCreation::start()`, `:226-228`); relayer exact-key body |
| V6 Cryptography | yes | no hand-rolled signature logic: Safe's own `checkNSignatures`; the verifier only reads `approvedHashes` |

| Threat | STRIDE | Mitigation |
|--------|--------|------------|
| Host key as owner by convenience | Elevation | `host_addresses` filled at provisioning (p41 41-03), read-back at every owner change |
| Stale approved hash executed later | Tampering | nonce consumed by a no-op (P3); removed owners' approvals void (S3) |
| Temporary role-token wearer after handover | Elevation | wearers in the read-back (P2) |
| Spend cap or empty fee wallet stops the fund | Denial | three exits (D-19), S17 |
| Creation front-run at a fixed address | Tampering | address commits the initializer (S9); only that set-up can be created |
| Unregistered Safe expects free sends | Denial | P1, S16 |

## Sources

- Primary (read as files this session): `CT` files cited above; `P39` `DirectPaymentRule.php:242-262`; SAFE `Safe.sol:316-346`, `OwnerManager.sol:58-89`.
- Secondary (printed, not opened with Read): `RELAY` `safeExec.js`, `registration.js`, `safeCreate.js`, `allowlist.js`, `config/networks.json`, README (`git show main:` and `fund-create:`); `45-CONTEXT.md`, `41-CONTEXT.md`, `42-CONTEXT.md`; SAFE `MultiSend.sol`, `SafeProxyFactory.sol`, `CompatibilityFallbackHandler.sol`.
- Tertiary: `ownermodel.py` (scratchpad, a pure-text model, not a run); everything marked `[ASSUMED]`.

## Metadata

**Confidence breakdown:** standard stack n/a; contract facts MEDIUM (tag source read, deployed bytecode not compared); relayer and site behaviour LOW-MEDIUM (unverified, code reading); pitfalls MEDIUM. **Research date:** 2026-11-24. **Valid until:** 2026-12-01 (v4 lanes are moving; `P39` and p45 change daily).
