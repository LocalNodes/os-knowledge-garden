# Pay it yourself, everywhere: research

**Written 2026-11-26** for the chief and the laptop lead, from the owner's ruling F41 (register, this branch). Reading only: no build, no run, no network. Every claim below is marked **(read: file:line @ref)** or **unknown**. Nothing here is verified by a run.

## The answer in three sentences

Today, if the community's fee service stops answering or its account runs dry, a group's money is stuck: the person who may send a group payment is offered to pay the fee themselves only when the fee service has clearly said "this fund is not covered", which a fee service that is down never says. The voting side is worse: every voting step (carrying out a passed vote, setting up voting, the name, role changes) is sent only by the fee service, and when the fee service can't be read even new proposals are paused. The fix is three pieces of work in the owner's order: first a group fund's own payments (joined with the send hold already designed, so two sends of one payment can't both go out), then carrying out a vote's result, then voting set-up, the name and role changes, with the voting module no longer requiring the fee module.

## What a person can do today when fee covering is down or empty, step by step

"Down" means the fee service doesn't answer. "Empty" means it answers but its account has no money, or has reached its spending limit. "Absent" means the site has no fee module at all.

**A group fund's payment (the approvers have signed; someone presses Send).**
- Absent, or covering switched off: the person who may send is offered "Cover the fee yourself" and sends from their own wallet. This works today. (read: SponsorCoverage.php:268-276 @SSA)
- Empty or limit reached: the page says the community's fee account can't cover it, and the payment waits. No offer. (read: SafeTransactionController.php:804-812, SponsorCoverage.php:128 @SSA; ruled so by F37 Q5(a) and F39)
- Down: the site keeps the fee service's last good answer forever, so a fund that was covered still reads as covered; Send asks the fee service, which can't be reached, and the person reads "We couldn't reach the community's network fee account, so nothing was sent. Try again in a few minutes." No offer, for as long as it is down. (read: SponsorCoverage.php:424-437, SafeTransactionController.php:831 @SSA; StatusMemory.php:48-63 @GS, which stores the read time but nothing reads it)
- Down behind the hosting gateway: the gateway, not the fee service, may answer. The fee module then can't tell whether anything was sent, so the payment is put on hold "until the public record settles it". Nothing was sent, so the public record never settles it. Stuck until someone acts, and today there is no button to act with. (read: SelfHostedRelayer.php:633-646 @GS, SafeTransactionController.php:728-735 @SSA. Whether Coolify's gateway answers 502 or 504 for a stopped container: **unknown**)

**Carrying out a passed vote that pays someone.** Three sends: start the payment on the voting contract, report the result (with a small deposit), then carry it out after the waiting period. All three are sent only by the fee service from the site's timed job. Down or empty: the step stops with "unknown" or "refused" and is tried again every cron run, forever; nobody is offered anything. (read: ExecutionPipeline.php:205-227, 336, 384, 448 @SG) Plan 44.1-08 already designs "Cover the fee yourself" for the third send only; it is not built, and it was parked by F36. (read: 44.1-08-PLAN.md, PARKED-BY-F36.md @df4087ae)

**Setting up voting, the name, and role changes.** Every send goes through the fee service: registering the group with it, the set-up transaction the approvers signed, the name (two sends a minute apart), and each batch of role changes. Down or empty: stuck with "refused", "limit" or "held"; organizers are told after 15 minutes of a hold. (read: SetupRunner.php:354, 374, 467 @SG; MembershipRunner.php:457 @SG; SendHolds.php:35 @SG) Without the fee module the voting set-up form says "Voting setup isn't available on this site right now." (read: VotingSetupForm.php:286-291 @SG)

**New proposals.** A check that the host holds no power over a group reads the fee service's account on every proposal request. When that read fails (kept for about 30 seconds), the check answers "can't tell", and any answer other than "all clear" pauses proposals. So a fee service that is down for longer than 30 seconds pauses new proposals in every voting group. (read: HostPowerCheck.php:236-249, 284-286 @SG; SponsorStatusCache.php:52-70 @SG; GovernanceAccess.php:165 @SG. Seen in a run: **unknown**)

**A new sign-up site.** The site only reports "ready" when the fee service answers. If it is down while a site is being created, that site fails with `web3_check_failed`. A site that is already running keeps serving. (read: docker/entrypoint.sh:276-298, 507-514, 700-715 @site)

## What a person could do after this work

- **A group payment:** the community covers it when it can. When the fee service answers "can't pay", "limit reached", or can't be reached before anything was sent, the approvers and the person being paid (F40) are offered to cover the fee themselves, on the same page, in plain words. Ordinary members read that it is waiting and who can send it. Two sends of the same payment can never both be asked: every send is recorded first, and a later one waits until the public record settles the earlier one. An organizer has one way out for a send that never went out.
- **A passed vote:** an organizer can do each of the three steps from their own wallet. For the "report the result" step they put up the small deposit, and the site tells them when to take it back.
- **Voting set-up, the name, role changes:** an approver can send the signed set-up and role changes from their own wallet; an organizer can register the name in two steps a minute apart, paying the name's price and the fees.
- **A site without the fee module:** voting works, every step paid by the person who does it.

## Technical part

### Refs read

| Short | Repo | Ref | Why this ref |
|---|---|---|---|
| SSA | safe_smart_accounts | `fffd88c` (`vfr-p39-offer-returns`, built on `18f2dba`) | F39's offer, the newest group-fund send code |
| SSA-AR | safe_smart_accounts | `ae894ee` (`vfr-p39-attempt-record`, also on `18f2dba`) | the send hold, 39-07 Tasks 1-3 built, parked |
| GT | group_treasury | `fe48a41` (`vfr-p39-offer-returns`) | same line |
| SG | safe_governance | `2516674` (`vfr-p39-offer-returns`, contains tag `1.0.0-alpha5`) | the newest voting module line; hub `1.0.x` is `9041207`, 219 commits behind it |
| GS | gas_sponsor | `546eece` (`1.0.x`) | the fee module with 45-17's definite answers |
| R | gas-sponsor-relayer | `47126d0` (`main`) | the fee service |
| site | fresh3 | hub main `153fe9eb` | entrypoint, readiness check |

The site's lock pins safe_smart_accounts 1.0.0-alpha9, group_treasury 1.0.0-alpha10, safe_governance 1.0.0-alpha5 and gas_sponsor 1.0.0-alpha1 (read: composer.lock @site). The working lines above are newer than the lock. Phase plans read: 39-07/08/09 and the send-hold index @`f7117463` (`voted-fund-refusal`), 44 and 44.1 @`df4087ae` (`p44-payment-decision-link`), 44.2-01 notes @`57f32c9d`.

### How the voting module uses the fee module

At SG, 93 non-test lines in 11 files name the fee module or its classes (the info file, the services file, the group module, VotesController, and seven services: ExecutionPipeline, SetupRunner, MembershipRunner, SetupApprovals, HostPowerCheck, SponsorStatusCache, RelayerEventPoller). The first sizing's "37 places in 10 files" counted differently: this count includes `use` lines and `catch` clauses.

- **Hard requirement:** `safe_governance.info.yml:9` lists `gas_sponsor:gas_sponsor`.
- **Service links:** all optional (`@?gas_sponsor.sponsor`, `@?gas_sponsor.status_memory`) in `safe_governance.services.yml:92, 98, 107, 122, 129, 150, 176`. VotesController asks `$container->has()` first (VotesController.php:121).
- **What breaks without the module:**
  - Code that creates a fee-module class fails with a fatal error, because Drupal doesn't load an uninstalled module's classes: `new SponsorNotConfiguredException` at SponsorStatusCache.php:65 and HostPowerCheck.php:241, and `SponsorStatus::fromRelayer` at SponsorStatusCache.php:58.
  - The fee-module type hints and `catch` clauses do not fail.
  - The send paths throw `UnexpectedValueException('No gas_sponsor.sponsor service.')`: ExecutionPipeline.php:904, MembershipRunner.php:448 and SetupRunner.php:1096.
  - Set-up approval refuses with NO_SPONSOR (SetupApprovals.php:618-621), because the group's registration message names the fee service's community and relayer.
  - The fatal-error reading is from code alone. **Unknown** without a run.
- **Jobs only the fee service does today:**
  - It answers wrong results within a minute, putting up double the deposit (R `src/watcher.js:11-20`).
  - It takes back its deposits (R `src/reclaim.js`).
  - It feeds alerts to the site (RelayerEventPoller.php, SG).
  - The site's own daily wrong-answer check stays and reads only the chain (WrongAnswerCheck.php header, SG). When the fee service is down, nobody answers a wrong result within the waiting period; the daily check only alerts the organizers.

### Each step, the own-wallet route, and what is new

**Group 1: a group fund's own sends, and carrying out an approved payment (SSA, GT).** On the approvers' path, a decision that names a payment becomes the payment (D20, 44-02), and approvers sign it. Sending it is the fund payment send below, so it needs nothing of its own.

- **Reuse as it is:** the own-wallet send of a fund payment exists. The browser asks the server "may I send now" with `{check: true}`, the wallet sends, and the browser reports the hash (read: SafeTransactionController.php:456-463, 473-528 @SSA; js/transaction-manager.js:734 @SSA). Who may press Send is the payment access check. F40 (approvers and the person being paid) replaces F33 there; 44.2-03 plans "members and approvers"; see question 4.
- **What blocks it today:** ownWalletRefusal() lets a group fund's own-wallet send through only on NOT_COVERED (SafeTransactionController.php:590-604 @SSA). withholdsApprovals() hands the signatures to the browser only then (:572-575).
- **Needed with it:** the send hold, already planned as 39-07, 39-08 and 39-09 and partly built on SSA-AR.
  - On SSA-AR: the attempt table and its update function, `SendAttempts` (886 lines), the community send taking an attempt before the fee service is asked, and adopting sends stored before the update (`git log 18f2dba..ae894ee` @SSA).
  - Not built: the pre-check and report carrying the attempt id (39-07 T4), the runners and withdrawals (T6-T7), the link rule and the organizer's way out (39-08), and the offer through the attempt record (39-09 T3).
  - Left open after the bounded round, as first-red tests: H2, H3, H4 and H5 (todo `2026-11-25-send-hold-plan-four-points-left.md`).
  - F37's five answers settle 39-08's checkpoint questions: (c), (a), (a), strict (a), and (a) for now.
  - SSA-AR and SSA have diverged by 12 commits and 1 commit, both on `18f2dba`. The files both lines change are SafeTransactionController.php and tests/src/Kernel/GroupFundSendTest.php (corrected after Codex's plan read).
- **New screens:** see the list below, items 1 to 3.
- **Tests needing a second run without the fee module:** SSA's group-fund send tests already run the "no gas_sponsor" case through `forFund()` (SponsorCoverage.php:274-276). Four SSA test files and two GT test files name the module. Each new offer test runs twice: once with the fee module and a stand-in fee service, once without the module.

**Group 2: carrying out a vote's result (SG).** Three sends, each open to any caller on chain, because the voting contract checks the call itself (read: R `src/sends/reality.js:1-33`):

1. **Start:** `addProposal(proposalId, txHashes)` on the group's voting module (ExecutionPipeline.php:311-356). The own route is a new browser send, with the call built by the server exactly as the fee service builds it. Nothing to reuse from SSA, which sends Safe transactions only.
2. **Report the result:** `submitAnswer(questionId, answer, 0)` with value = `minimumBond` (R reality.js:149-186).
   - The fee service decides the answer from the voting service's verdict. An own route needs the site to compute the same answer; the site already does this for its daily check (WrongAnswerCheck.php header).
   - **Deposit:** the default is `minimum_bond_wei: '1000000000000000'`, 0.001 of the network's coin (config/install/safe_governance.settings.yml:4). Whoever reports puts it up. After the result is final, that person must claim it back (Reality's claim and withdraw; the fee service does this in `reclaim.js`).
   - Holder options: the person who reports (recommended, question 7), or the group fund through an approvers' transaction (slower, and needs a signed transaction for each vote).
3. **Carry it out:** `executeProposalWithIndex(...)` after the waiting period (ExecutionPipeline.php:396-458). 44.1-08 designs this route (OwnCarryOutController, `carry_out_own`). It never touches the Safe's number, so the send hold does not apply. SG's SendHolds do (ExecutionPipeline.php:460-533).

- **Who must come back:** an organizer for each step, because the three happen hours apart (the waiting period is the group's). Later, the reporter again to take back the deposit.
- **Size:** 44.1-08 and 44.1-09 already plan step 3, its offer and its button. Group 2 is therefore about two new sends plus a deposit screen, not three.

**Group 3: voting set-up, the name, role changes (SG).**

- **Set-up transaction and role-change batches** are stored as SSA payments signed by the approvers (SetupApprovals.php:234 `createServerBuilt`; MembershipRunner.php:30-60). SSA's own-wallet send can send them as it is, once the runner lets a person send instead. 39-07 T6 makes both runners take attempts, so the two ways can't race.
- **Registering the group with the fee service** (SetupRunner.php:354) is not a chain step. Without a fee service it is skipped.
- **The name:** the fee service commits, waits until the commit is `MIN_COMMITMENT_AGE` + 1 second old, then registers with the group fund as owner, paying the name's price (R `src/sends/ens.js:1-10, 256-270`).
  - Own route: an organizer sends "commit", the site keeps the secret, and after the wait the same organizer (or another) sends "register".
  - Two sends with a wait: the organizer comes back after about a minute. The page can keep them waiting with a countdown, or tell them to come back.
  - On a practice network the price is a test token the fee service mints (ens.js:235). An own route needs that too: **unknown** whether a person's wallet can mint it.
- **Publishing the voting rules** to the voting service is a signed message, not a chain send, so there is no fee.

### What "fee covering is down or empty" looks like to the code, and what it should become

| Case | How the code tells today (read) | What the person sees today | Should become |
|---|---|---|---|
| Fee module absent | `sponsor === NULL` (SponsorCoverage.php:274) | own-wallet offer (group fund payments); voting stuck or fatal (above) | own-wallet offer everywhere |
| Covering switched off | setting exactly false (:274) | own-wallet offer | same |
| Status never read, or "not said" | `lastStatus()` NULL, or the coverage mark not said (:424-437, F35) | "Couldn't check the network fee account right now. Try again." The fee service is never asked (SafeTransactionController.php:691-698) | Send asks the fee service anyway; its answer decides (question 1) |
| Down: no connection, nothing sent | `SponsorUnavailableException` (SelfHostedRelayer.php:558) | "We couldn't reach … Try again in a few minutes." (:831) | offer to cover the fee yourself (question 1) |
| Down behind a gateway | `SponsorOutcomeUnknownException` (SelfHostedRelayer.php:556, 646) | held, nothing to press | held under an attempt; the organizer's way out (F37 strict) |
| Empty | `SponsorFeeAccountEmptyException` (SelfHostedRelayer.php:633) | "The community's fee account can't cover this payment right now." Waits | offer (F37 Q5 (b), F41) |
| Limit reached | `SponsorCapReachedException` | "… reached its limit for now … until ‹time›." Waits | offer, still naming when the limit frees up |
| Last good read is old | never: no age check | covered forever | unchanged: the send-time answer decides, with no timer (F36, F37) |

The status page never checks whether the fee service is up. The answer to an actual send is the only answer that is both definite and current. That is why the proposal keys the offer to the send-time answer and adds no timers.

### Tests that need a second run without the fee module

- **SG:**
  - 21 test classes extend `ExecutionTestBase` or `GovernanceGroupKernelTestBase`. Both bases enable `gas_sponsor` and `gas_sponsor_fixture` (GovernanceGroupKernelTestBase.php:93-97).
  - Eight more test files name the module themselves.
  - Of the 53 test files, every one that enables safe_governance pulls in the module today through the info file.
  - Proposal: one base switch, "without the fee module", and a second run of the step tests: ExecutionPipelineTest, SetupRunnerTest, MembershipRunnerTest, SetupApprovalsTest, HostPowerCheckTest, VotingSetupFormTest, GovernancePagesTest.
- **SSA:** GroupFundSendTest, SponsoredPaymentViewTest and PaymentViewTest already have no-module cases. The new offer causes get one each.
- **GT:** the group payment test, already adapted on its `vfr-p39-offer-returns` branch.

## Proposed split into phases, in the order of value

| Phase | What | Rough size |
|---|---|---|
| **48 (part 1, planned here)** | The send hold (39-07 to 39-09, re-based onto the offer-returns line), the four open points, and the offer on every definite send-time answer, "can't be reached" included. Group fund payments and the approvers' payments made from a decision. | Large: 7 plans, three repos (SSA, GT, SG runners), one update function (already built). About the size of phase 39. |
| **B (part 2)** | Carrying out a vote's result yourself: start, report with deposit, deposit return. Folds in 44.1-08 and 44.1-09 (the carry-out offer). | Medium to large: two new sends, a deposit claim, two or three screens. Depends on 44.1. |
| **C (part 3)** | The voting module without the fee module: optional in the info file, the fatal points fixed, the host check and set-up approval without a fee service, the set-up and role sends by an approver's wallet, the name in two steps, and the test base switch. Ships as safe_governance's next alpha. | Large: about 10 files, the name's two-step flow, the second test run. |

## New screens that need a canvas (none drawn here)

Each item names the approved canvas screen it changes, from the p44 canvas (`~/Code/localnodes/lead-handoff/p44-canvas/index.html`), or "none" when the page has no approved screen. Owner's rule of 11-26: a page with no approved screen is not built before the chief is told.

1. **Group payment, fee service can't be reached or has no money** (approvers and the person being paid): the cause sentence and "Cover the fee yourself". Changes approved screen 15 "Approved: send it". The same causes would reach 17b and 21a when phase 44 re-opens its clearing offer.
2. **Group payment while an earlier send is being settled**: what everyone sees, and the organizer's link "The earlier send didn't go out" (F37's words). Changes screen 15.
3. **The organizer's way-out confirm page**, with F37's sentence, and the strict case: "send a do-nothing payment at this number instead". None.
3b. **The do-nothing replacement payment's page** (added in the bounded round): what approvers sign, and its "Cover the fee yourself" whatever the status says. None. It is the same step as the approvers' "Clear this payment", which is 17b and 21a's pattern.
4. **Vote result: start it yourself** (organizer), when the fee service can't. Changes 7b "Passed: the fee account can't cover carrying it out".
5. **Vote result: report it yourself, with a deposit**: what the deposit is, in plain words, and that it comes back. Changes 7b.
6. **Take your deposit back** (a notice to the person who reported, and its button). None.
7. **Voting set-up: send it yourself** (an approver), on the set-up progress page. None.
8. **The name in two steps**: "Reserve the name", then the wait, then "Finish". Covers coming back after the wait. None.
9. **Role changes: send them yourself** (an approver), on "Approve new members". None.
10. **Proposals paused because the fee service can't be read**: today's line changes or goes (question 6). None.

## The laptop lead's answers (11-26, register F42 to F53)

All twelve answered, word for word in `~/Code/localnodes/lead-handoff/chief/PAY-IT-YOURSELF-ANSWERS-1126.md`:
- **Q1:** (a) (F42).
- **Q2:** strict now; asking the fee service later is a todo (F43, `2026-11-26-ask-the-fee-service-whether-it-sent-a-held-payment.md`).
- **Q3:** the two sentences as proposed (F44).
- **Q4:** F40 (F45).
- **Q5:** yes (F46).
- **Q6:** yes (F47).
- **Q7:** yes; the page says the amount and that it comes back (F48).
- **Q8:** accept now and say so in "How this works" (F49).
- **Q9:** keep (F50).
- **Q10:** (c) (F51).
- **Q11:** yes, for that replacement only (F52).
- **Q12:** yes (F53).

The questions below are kept as they were asked.

## Open questions for the laptop lead (as asked)

**Q1. When is "fee covering is down" definite enough to offer "Cover the fee yourself"?** F35 says "not said" is never an offer; F41 says a down fee service must not stop anyone.
- (a) The offer comes only from the fee service's answer to an actual send: "can't pay", "limit reached", or "could not be reached, nothing sent". When the status can't be checked, Send asks the fee service anyway, instead of refusing.
- (b) Also offer when status reads have failed for some time. That needs a timer, against F36 and F37.
- (c) Offer whenever the status isn't a definite "covered".
- **Recommend (a).** Every offer then follows a definite answer about this very send, so F35's point (never guess) holds and no timer is added. This also answers the send-hold index's Q5 (b) and its STOP 7: 44-05:63 and 44-12:206-209 bind the offer to "not covered" only, and the chief updates them.

**Q2. The gateway case.** A fee service that is down behind the hosting gateway can produce "maybe sent" (held), and under F37's strict answer only the public record or a do-nothing payment ends it, so the organizer pays one extra fee.
- (a) Keep it strict.
- (b) Ask the fee service, when it is back, whether it sent anything for this payment (gas_sponsor has `sendStatus(chain, hash)`, GasSponsorInterface.php:263, keyed by a transaction hash it would have returned). If it answers "nothing" for this payment, close the attempt as unused.
- **Recommend (a) now and (b) as a follow-up.** Whether (b) can be keyed to the payment rather than to a hash is **unknown**.

**Q3. The wording of the new causes** (W1, plain).
- Working text: "The community's fee account isn't answering right now. You can cover the fee yourself and send it."
- Working text for empty: "The community's fee account has run out for now. You can cover the fee yourself and send it."
- **Recommend:** these, or the lead's words, put on the canvas.

**Q4. Who is offered on a group payment.** F40 (approvers and the person being paid) or 44.2-03's "members and approvers".
- **Recommend F40.** It is the later ruling and the owner's reason. 44.2-03 must then follow it (STOP for the chief).

**Q5. Without the fee module, what does the voting module do?**
- (a) Every step offers the person's own wallet, the host check reads only the configured host addresses, and set-up skips registering with a fee service.
- (b) Voting stays off without the fee module.
- **Recommend (a)**: the todo's and F41's words.

**Q6. Proposals paused while the fee service can't be read** (host_unknown).
- (a) Use the last address the fee service gave (the host's account rarely changes), and pause only when it has never been read.
- (b) Keep the pause.
- **Recommend (a).** The owner's position: groups' decisions keep working either way.

**Q7. Who holds the deposit for reporting a vote's result.**
- (a) The organizer who reports. The site reminds them to take it back once final.
- (b) The group fund, through an approvers' transaction.
- **Recommend (a).** On a real-money network it is about the network's minimum deposit; the amount is the group's setting.

**Q8. Wrong results while the fee service is down.** Nobody answers a wrong result within the waiting period; the site's daily check only alerts the organizers.
- (a) Accept it, and say so in "How this works".
- (b) Let an organizer answer back with their own deposit from the alert.
- **Recommend (a) for part 2, (b) as its own later work.** Real-money groups have F31's advice to start with approver funds.

**Q10. A wallet that refuses after the site said "you may send"** (found after both plan reads; from reading 39-07 @f7117463 and SSA @ae894ee, unverified).
- What happens: the person presses "Cover the fee yourself"; the site records the attempt and answers "may send"; then their wallet refuses. They pressed reject, or the wallet has no coin for the fee.
- No coin is the ordinary state of a member's wallet under F1. No route tells the site "my wallet refused, nothing was sent". The attempt stays open at stage "asking", and under F37's strict answer only the public record or the do-nothing payment (one more fee, and the approvers sign again) gets past it.
- (a) Keep it strict.
- (b) The same browser that took the attempt may report "the wallet refused, nothing was sent" with the attempt id. The site closes that attempt as unused. The risk: a browser that lies and broadcasts anyway costs at most one fee, never a double payment, because one number executes once (accepted class, H41).
- (c) As (b), and before "Cover the fee yourself" the page says, in plain words, that paying yourself needs a little coin in your own wallet for the fee.
- **Recommend (c).** Without it, an outage plus one cancelled wallet prompt makes the organizer pay a do-nothing payment.

**Q11. The replacement always offers paying yourself** (chosen in the bounded round, needs the lead's word). The do-nothing payment the organizer makes by the strict step offers "Cover the fee yourself" whatever the fee status reads, including "can't tell". This goes past F35 ("not said is never an offer"). The reason: the community route is what failed, and the organizer's explicit step is the authority.
- **Recommend yes**, limited to that replacement.

**Q12. A missing or broken covering setting** (chosen in the bounded round). Send now asks the fee service unless the setting is exactly off; today it answers "can't check".
- **Recommend yes.** It never makes an offer by itself; only the fee service's answer can.

**Q9. A new site while the fee service is down** fails its sign-up.
- (a) Keep failing it.
- (b) Report ready with funds working on own wallets, and a notice to the host.
- **Recommend (a) for now.** It is the host's own service at the moment of creation; not part 1.

## STOP for the chief (part 1 touches other lanes' plans)

1. 39-07, 39-08 and 39-09 are phase 39's plans. Phase 48 builds them, re-based, and does not edit their files. The chief decides whether phase 39's lane or phase 48 builds them.
2. 44-05:63, 44-12:206-209, 44-10 G43-G45 and 44-12 Task 3 (the clearing payment's offer, parked by F36) bind the offer to "not covered". F41 and Q1 (a) widen it.
3. 44.2-03 (who reaches sign and send) against F40, as in Q4.
4. 44.1-08 (vote carry-out offer) and 44.1-09 come back under part 2 (phase B), not part 1.
5. Merge order of the SSA lines: `p44-2-members-and-approvers` (from alpha9), `vfr-p39-offer-returns` and `vfr-p39-attempt-record` (both from `18f2dba`).
6. **F40 is a gate for phase 48's offer.** The accounts lane is building F40's send rule now on the 44.2 hub branch (safe_smart_accounts `p44-2-members-and-approvers`; the chief, 11-26). At the refs read here it is not there yet. The access check at `fffd88c` admits record owners, signers and administrators and never checks the person being paid (SafeTransactionController.php:983-1030).
7. 44.2-03 @`df4087ae`:37-40, 129 strips target, call data and signatures from an outside recipient, which the wallet send needs. 44-11:155-167 and 44-12:104 make the payment routes signer-only after the decision window.
8. A site administrator outside the group can read a payment's data (Codex, HIGH, unverified): todo `2026-11-26-site-administrator-outside-group-reads-payment-data.md`. 44.1-08's 900-second pause (the send-hold index's STOP 9) is a timer.
