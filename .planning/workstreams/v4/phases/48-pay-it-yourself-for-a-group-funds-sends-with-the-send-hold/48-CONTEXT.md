# Phase 48: Pay it yourself for a group fund's sends, with the send hold (part 1 of F41) - Context

**Gathered:** 2026-11-26 by a reader-planner for the chief (task task_39e220ac0966). Phase number given by the chief (47 is Decisions in Every Group). Plans only: nothing here is built. Research: `.planning/research/pay-it-yourself-everywhere.md` (this branch). The planning artifacts were written inline by one session, with no planner or checker subagents (the task forbids helpers); Codex is the plan reader, twice.

<domain>
## Phase boundary

When the community's fee service is absent, down or empty, the person who may send a group fund's payment (F40: the fund's approvers and the person being paid) can send it from their own wallet, and two sends of one fund's number are never both asked. This covers:

- the approvers' path (a payment the site made from an agreed decision, 44-02, or a small expense);
- every other payment of a group fund sent through safe_smart_accounts' send endpoint;
- the two safe_governance runners that send fund transactions (set-up and role batches). They take attempts so they cannot race a person's send. Their own pay-it-yourself route is part 3, not here.

The work is the send hold, already designed as phase 39's plans 39-07, 39-08 and 39-09 (`voted-fund-refusal` @`f7117463`) and partly built on `vfr-p39-attempt-record` (SSA `ae894ee`, GT `e891834`, SG = `06f2189`). On top of it, F41 widens the offer from "definitely not covered" to every definite answer the fee service gives to an actual send, "could not be reached, nothing sent" included.

**Not in this phase:**
- carrying out a vote's result (part 2, with 44.1-08 and 44.1-09);
- voting set-up, the name and role changes by a person's wallet, and the voting module without the fee module (part 3);
- the sign-up readiness check (research Q9);
- 44-12 Task 3 and 44-10 G43-G45 (phase 44's units; the chief re-opens them against this phase's rule, STOP 2).
</domain>

<rulings>
## Rulings (register on this branch)

- **F41 (11-26, owner):** if the relayer goes down or the community fee wallet is out of funds, users need to be able to use their site and their groups' decisions, and especially their funds, either way.
- **F1 and its 11-24 notes:** covered when it can be, pay it yourself when it can't, never stuck; a member who cannot do the step is never told to pay.
- **F35:** "not said" is not known and is never an offer. Kept: this phase never offers on a status read alone (research Q1 (a)).
- **F36:** no timers.
- **F37** (the five answers):
  - Q1 (c): the public record, or an organizer's step that records who.
  - Q2 (a): the words "The earlier send didn't go out" and "If the earlier send did go out after all, nothing is paid twice; one fee may be spent."
  - Q3 (a): "This account has a payment waiting to be sent. Send it, then link the account."
  - Q4 strict: once asked, the organizer's step does not release; the do-nothing payment at that number is the way past.
  - Q5 (a), widened by F41 (Q1 below).
- **F39:** the offer returns for group funds on a definite not-covered mark; the hold was parked. F41 un-parks it: "This JOINS the send-hold redesign already ordered" (chief's brief).
- **F40:** who may send: the approvers and the person being paid.
- **H39:** a published module of ours that adds a table ships one schema-only update function. Already built as `safe_smart_accounts_update_9006()` on SSA-AR.
- **H41 / owner 11-25:** a same-instant race or a single small fee is a todo, not a fix round.
- **W1, F13:** plain words; nothing names chains or wallets on a member's screen.
- **Owner 11-26** (CLAUDE.md, "a tool's success line is not proof"): an upgrade-only change is checked on an existing site moved to the new image. Update 9006 is one, so the gate has that leg.
</rulings>

<decisions>
## Implementation decisions

- **D-01 Base.** One branch per repo, `p48-pay-it-yourself`, cut from `vfr-p39-attempt-record`'s tips (SSA `ae894ee`, GT `e891834`, SG `06f2189`), with `vfr-p39-offer-returns` merged in (SSA `fffd88c`, GT `fe48a41`, SG `2516674`). The SG merge brings tag 1.0.0-alpha5 too. The chief may name other bases (STOP 5 of the research). Plan 48-01 records the ancestor checks.
- **D-02 The design is 39-07, 39-08 and 39-09 as written @`f7117463`.** Each 48 plan names the 39 tasks it builds and lists only what changes. The 39 plan files are not edited (another lane's).
- **D-03 The four open points** (H2, H3, H4, H5; todo `2026-11-25-send-hold-plan-four-points-left.md`) are closed in 48-02, before anything builds on the attempt record. Each starts with its first-red test from the index's last table:
  - **H5:** a hold written after an unknown outcome counts only while its attempt is still open. Every reader of a hold (`ReceiptStatusUpdater::held()` through SendAttempts, SG `SendHolds`) checks the attempt row. A release that closes the row therefore makes any later hold write dead, with no lock and no atomic pair.
  - **H4:** the way past an unbindable revert makes the do-nothing payment at N directly. It does not call `createNonceFiller()`.
  - **H3:** start by checking whether `fcfc40f` ("held from the first time anything reads it") already closes it.
  - **H2:** the test mutates each guard by itself.
- **D-04 The offer (F41; ruled by the laptop lead 11-26 as register F42, Q1 (a); F51, F52, F53 for Q10 to Q12).**
  - A group fund's Send always tries the community first when the fee module is present and covering is not exactly off. Status "covered" and status "can't tell" both ask the fee service; only a definite "not covered" status skips straight to the offer, as today.
  - The fee service's answer to that send decides:
    - a hash: sent;
    - `SponsorCapReachedException`, `SponsorFeeAccountEmptyException`, `SponsorNotConfiguredException(chain_not_sponsored)`, or `SponsorUnavailableException` (not its empty subclass, and not `SponsorOutcomeUnknownException`): the attempt closes `unused` with its refusal kind (`limit`, `cannot_pay`, `network`, `unreachable`), and the offer stands for that payment while that is the last closed attempt at (fund, N) and no attempt has been taken since (39-09 Task 3's rule, widened);
    - `SponsorOutcomeUnknownException`: held under the attempt, with the way out (48-05).
  - No clock anywhere.
  - The offer, and handing the approvals to the browser, go to F40's audience only (D-05).
- **D-05 Who is offered (changed after Codex's plan read, HIGH 3).** F40 is a hard dependency, not an assumption: the base does not implement it (SafeTransactionController.php:983-1030 @SSA admits record owners, signers and administrators and never checks the payee; GT GroupTreasuryController.php:792 chooses the page's Send separately). 48-06 does not start until the chief names a landed ref where F40 is built on every route a send uses (/data, /sign, /execute and its pre-check) and on both page contexts (personal page and group fund page). That ref must have tests for four people: the person being paid, an approver, an ordinary member and an administrator outside the group. It must also define the minimum transaction data the person being paid receives to build the wallet send (target, value, data, operation, nonce and the approvals), and give nothing more to anyone else. The accounts lane builds it on the 44.2 hub branch (the chief, 11-26); this phase does not change the access check itself.
- **D-06 Words.** The cause sentences are the laptop lead's (register F44), plus F51's coin sentence as the approved canvas words it. Each lives in one place (`SponsorCoverage` constants). The screens are the research's canvas list items 1, 2, 3 and 3b; a canvas worker is drawing them for the owner (the chief, 11-26). No screen task runs before the owner has seen them (H6). 48-05 Task 3 and 48-06 Task 3 are CHECKPOINTS.
- **D-10 The canvas answers (the laptop lead, 11-26, ~/Code/localnodes/lead-handoff/chief/PAY-IT-YOURSELF-CANVAS-ANSWERS-1126.md; questions in `~/Code/localnodes/lead-handoff/pay-it-yourself-canvas/NOTES.md`).** 1: exactly "You need a little ETH in your own wallet to cover the fee." with the network's own coin symbol in place of ETH. 2 (a): an ordinary member sees no cause. 3 (b): "The community's fee account doesn't cover payments on this site yet." for both 15 and 7b (he names 7b's change to the owner). 4 (a): one button. 5 (a): the way-out button reads "Clear this payment". 6 (a): non-organizers are told an organizer can clear it. 7 (a): approvers only send the clearing. 8 (a): the built payment pages move to the group frame (group header, left column, tabs), as its own small unit ahead of part one's page work (todo `2026-11-26-payment-pages-in-the-group-frame.md`; not planned in this phase). 9: the caption is enough. 10: no picture. 11: keep 17c's way. The draft sentences stand as drawn: he publishes the canvas as drawn and republishes when 1a and 1b are redrawn.
- **D-07 No timer, no TTL, no expirable store** in new code (F36). Same check as 39-07's verification.
- **D-09 Canvas per page (owner 11-26, RULES-FOR-LANES CHANGED 11-26 01:56).** Every page this phase adds or changes names the approved canvas screen it implements, from `~/Code/localnodes/lead-handoff/p44-canvas/index.html`:
  - the group payment page's Send and its offer: screen 15 "Approved: send it" (approved);
  - the new causes (unreachable, run out) and the busy state: no approved screen yet (research canvas list items 1 and 2; drawn on the "Cover the fee yourself on group payments" canvas, D-10);
  - the way-out confirm page: no approved screen yet (research item 3);
  - the member's waiting panel (1c) and the clearing's own page (3b): no approved screen yet.
  The UI design contract is `48-UI-SPEC.md` (11-26), written from the canvas "Cover the fee yourself on group payments" (`~/Code/localnodes/lead-handoff/pay-it-yourself-canvas/`), published by the laptop lead and awaiting the owner's look; it gates every page task and nothing else.
  A page with no approved screen is not built until the chief has been told and the owner has approved one (the checkpoints in 48-05 Task 3 and 48-06 Task 3). At the gate, each built page's screenshot is put beside its canvas screen (same state, desktop and phone), and every difference in layout, words and controls is fixed or listed as a NAMED CHANGE.
- **D-08 Two runs of the offer tests**: with the fee module and a stand-in fee service, and without the fee module (`forFund()` answers NOT_COVERED). The SSA kernel base already supports both (SponsoredPaymentViewTest, GroupFundSendTest).

### Claude's discretion
Test class split, helper names, and the exact merge resolution of the overlapping hunks, within the decisions above.
</decisions>

<canonical_refs>
## Canonical references

- Research: `.planning/research/pay-it-yourself-everywhere.md` (refs table at its top).
- Phase 39's send-hold plans and index: hub `fresh3.git` branch `voted-fund-refusal` @`f7117463`, `.planning/workstreams/v4/phases/39-one-door-for-spending-voted-fund-refusal-default-off-and-app/{39-07,39-08,39-09}-PLAN.md`, `39-SEND-HOLD-PLAN-INDEX.md`, `39-SEND-HOLD-RED-OUTLINES.md`.
- Codex reads of those plans: `/home/dev/orca/workspaces/fresh3-orca/voted-fund-refusal/.chief-reviews/vfr-send-hold-plan-{codex-read,codex-second-pass,scoped-confirm}.md`.
- Phase 44 binds: `p44-payment-decision-link` @`df4087ae` (44-05:63, 44-12:206-209, 44-10 G43-G45, PARKED-BY-F36.md); 44.2: `p441-setup-leak-run` @`57f32c9d`.
- Module repos: `~/hub/{safe_smart_accounts,group_treasury,safe_governance,gas_sponsor}.git`.
- Code entry points (SSA `fffd88c`):
  - `SafeTransactionController.php:415-536` (execute), `:571-604` (withholdsApprovals, ownWalletRefusal), `:616-628` (precheckSend), `:659-742` (executeSponsored), `:804-832` (sponsorRefusal);
  - `SponsorCoverage.php:268-283` (forFund), `:296-303` (refusalKind);
  - `PaymentView.php:692-724` (actions);
  - `js/transaction-manager.js:379-405` (the sponsored send and its cover_yourself branch).
- Fee module (GS `546eece`): `SelfHostedRelayer.php:541-559, 615-647` (which answers mean nothing was sent).
</canonical_refs>

<stops>
## STOP for the chief (before the build)

1. Who builds the send hold: phase 39's lane on its plans, or this phase. If phase 39's lane builds it, this phase becomes 48-06 and 48-07 only, on that lane's tips.
2. 44-05:63, 44-12:206-209 and 44-10 G43-G45 bind the offer to "not covered". D-04 widens it. The chief updates those contracts before 48-06 merges. This is the send-hold index's STOP 7.
3. 44.2-03 against F40 (D-05): its "members and approvers" audience, and its stripping of target, call data and signatures from an outside recipient (44.2-03 @df4087ae:37-40, 129), which the wallet send needs (js/transaction-manager.js:480-501 @SSA).
5. 44-11 @df4087ae:155-167 makes the four payment routes signer-only after the decision window, and 44-12:104 makes clearing payments signer-only: a person being paid who returns after 30 days is refused. The chief reconciles these with F40 before 48-06.
6. F40's build is a gate for 48-06 (D-05). F40's send rule is being built now by the accounts lane on the 44.2 hub branch (safe_smart_accounts `p44-2-members-and-approvers`, the chief, 11-26); 48-06 takes that ref once it lands.
4. The send-hold index's STOP 1, 8 and 9 stand as written there.
</stops>

<review_log>
## Review log

1. Codex plan read at 8d7c89c9: "Verdict: 3 HIGH". It also found MEDIUM 4-7 and LOW 8-10. The read is in `.chief-reviews/p48-plan-codex-read.md`.
2. One fix round on all ten findings:
   - HIGH 1: one send mode drives the page, the wallet parts and the browser (48-06 Task 3).
   - HIGH 2: the do-nothing payment is made at N exactly, its reserved attempt is claimed, and the end-to-end exit is tested (48-02 Task 2, 48-05).
   - HIGH 3: F40 is a gate, with four-person tests and the minimum data the person being paid needs (D-05, STOP 6).
   - MEDIUM 4: STOP 3 and STOP 5.
   - MEDIUM 5-7: one live-hold rule for every reader, legacy holds adopted first, and the existing atomic write kept as a guard (48-02 Task 1, 48-04 Task 1).
   - LOW 8: two fixtures (48-02 Task 4).
   - LOW 9: precedence settled; offerFor() is asserted directly (48-06 Task 2).
   - LOW 10: the overlap files corrected (research, 48-01).
   - Also the owner's canvas rule of 11-26: D-09.
3. Codex second pass at bc0bb906, in a fresh session with the brief unchanged except the commit it names: "Verdict: 2 HIGH", MEDIUM 3-6 and LOW 7 (`.chief-reviews/p48-plan-codex-second-pass.md`).
4. One bounded round with a hard exit, under the laptop lead's standing leave for unbuilt plans (11-25):
   - HIGH 1: the replacement always offers its own-wallet send.
   - HIGH 2: every sibling gate knows the superseded original.
   - MEDIUM 3: a take sequence.
   - MEDIUM 4: a cache tag.
   - MEDIUM 5: the availability gate follows the same rule.
   - MEDIUM 6: reuse of an existing filler.
   - LOW 7: the atomicity claim replaced by a mutation per reader.
   A scoped confirm follows. Anything it does not call fixed becomes a first-red test plus a todo for the chief, with no further design change here.
</review_log>
5. Codex scoped confirm at 8dd29d65: "Verdict: all fixed" (`.chief-reviews/p48-plan-scoped-confirm.md`; reviews are kept in the worktree, which git ignores). The Gemini read is owed (money change): `.chief-reviews/p48-plan-gemini-prompt.md`, at this branch's tip.
6. Codex scoped look at f3ae9dc4 (fresh session, static reading, rating paragraph), covering only what was added after the scoped confirm (Q10 to Q12 in 48-06 Task 1, the walk leg for an empty wallet, the STOP list, the canvas lines, the todo): "Verdict: no HIGH", no findings. The laptop lead's answers (F42 to F53) went in after it, in the same commit as its result.
7. All review files are copied to `~/Code/localnodes/lead-handoff/chief/reviews/` with the prefix `p48-plans-`.
