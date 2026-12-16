# Send again, and cover the fee yourself: the smaller send plan (index, 28 November)

**Folded onto main, 28 November (money lead):** these plan files and the outline they are written from (`39-RESEND-OUTLINE.md`, here, copied from commit db7c4ff02) now live on main; the branches `send-again-plan` and `voted-fund-refusal` are archived under `archive/1128/`. No builder starts before the accounts release is out. Before building, the plan is checked against that release: its fix changed what a failed, replaced or dropped payment's page says (no money claim without the payment's own failed run), and the allowance now counts every failure that isn't proven. Where this plan and the released code differ, the released code wins and the plan is corrected first.

**State on 28 November, after the laptop lead's answers (`~/Code/localnodes/lead-handoff/chief/STUCK-SEND-REDRAW-ACCEPTED-1128.md`; his words rule, not this summary):** the stuck-send redraw is accepted by him, and the owner sees it for a yes or a change. Every page task may be planned on it now. **The builder still waits for the accounts lane's next release** (section 3). "Stop this payment for good" is out for the pilot (39-15). The only stop of a payment is One Door's existing clearing step as built (the fund's approvers, after the window); its open finding, that a saved stop does not make the site refuse the original, stays that lane's failing test.

Plan text only. Nothing here is built. Plans: `39-10` to `39-14` (one per unit of the outline; the outline's sixth unit, `39-15`, is out for the pilot and kept only as a record) and `39-16` (the gate). The outline this is written from has the chief's word; it is `39-RESEND-OUTLINE.md` in this folder (commit db7c4ff02).

It replaces the send-hold plans 39-07 to 39-09 and phase 48's 48-01 to 48-06, which rest on the attempt record. None of those is patched or built (triage ruling 8). 48-07's walk is rewritten in full as 39-16, because 48-07 as written reads back the attempt table and walks the old way out.

## 1. Prior art (rule R2; first on purpose)

Source: `/home/dev/executor-runs/39/p39-hold/stuck/SAFE-TOOLS-STUCK-SEND-1128.md` (Safe's contract 247b8ce, transaction service 07c6774, wallet app c653233, protocol kit 6bd6a22, two help pages; code reading, no chain run).

| What open source already does | Use, adapt or skip | Why |
|---|---|---|
| Safe's contract: the fund's number is the only guard. A send that reverted or was dropped leaves the number unused and the approvals good; once anything runs at a number, every other signed payment at it fails for good. Our payments set every fee field to zero, so a failing inner call reverts as a whole (v1.4.1, `GS013`; 1.3.0 was not read). | **Use.** | It is the rule the owner asked for: nothing reached the public record, so the same approved payment is sent again. It can never pay twice. |
| Safe's transaction service: a payment stays queued, with its approvals, until something runs at its number. | **Use.** | "Failed" means reverted or dropped with the number unused. "Spent" means the number was used. |
| Safe's wallet app: Execute is offered again after a failed, reverted or not-found send; the only "one at a time" is a pending flag in one browser. | **Adapt.** | We keep one server-side refusal: while a send's hash is stored and unsettled, everyone gets a 409. We skip the per-browser flag. |
| Safe's wallet app: gives up on a relayed send after 3 minutes, and on a wallet send after a timeout. | **Skip.** | No timer decides whether a send went out (F36). |
| Safe's "empty cancellation" at the same number: a deliberate stop, signed by the approvers. Deleting from the list "does not invalidate the transaction data". | **Use as the stop only.** | It is never the way out of a stuck send (morning ruling 1). The one flow that has this step is One Door's "Clear this payment" (plan 44-12), as built. No page of these plans links to it for the pilot (39-15 is out). |
| Safe's "speed up": the sending wallet resends with a higher fee. | **Skip.** | The fee account and the person's wallet manage their own fees. |
| Rate limits per key in Drupal core (`flood`) and the expiring key-value store. | **Adapt.** | The fee account's resend limit is a count of send times per payment in the expiring key-value store, under core's lock. Core's `flood` service was considered and skipped for one reason: it answers only allowed or not, with no "free again at" time, which the page's sentence needs. (It counts inside the window whether or not cron has cleaned up; an earlier line here said otherwise and was wrong.) |

Second search, for the limit itself (rule R2 asks for one per design problem): OpenZeppelin Defender relayers and Gelato relay cap spending per relayer or per sponsor balance, not per relayed transaction; gas_sponsor's own limit is of that kind and stays the backstop. No open-source relayer was found that limits retries of one Safe transaction, which fits: Safe's tools leave retries to the person.

## 2. Rulings carried (by reference; their files rule, not this list)

- `~/Code/localnodes/lead-handoff/RESUME-1128.md` item 4, and rules R2 to R6.
- `chief/RULINGS-1128-MORNING.md` item 1 (register A10-1128): resend first; a decision is spent only when its payment went out or its number was used by something else; then a prefilled copy.
- `chief/RESEND-RULE-1128.md` points (i) to (v).
- `chief/TRIAGE-RULING-1128.md` item 8.
- The laptop lead's answer (a) to Question 1 of the Safe-tools page, with: the fee account pays at most a few resends of one payment in a short time (accepted figure: 3 in any 60 minutes); the page says sending again cannot pay twice; the limit on cancelled payments is stated in the threat section.
- The laptop lead's answers of 28 November to the open points (`chief/STUCK-SEND-REDRAW-ACCEPTED-1128.md`), carried in section 11: the stop link and its confirm screen are out for the pilot; 3 sends by the fee account in 60 minutes, the first included; states with no drawing are drawn inside the UI contract with the same parts, with no owner round; a cancelled payment's own sentence; one rule for personal accounts and group funds; nothing new for a payee outside the group; the send-again builder closes differences 5 to 8 of the payment page.
- Register F40 (who may send: the fund's approvers and the person being paid), F36's rule that no timer decides a send, W1 (no chain words for visitors), F1 (a member is never told to pay).
- Register F42 to F53: one line each in section 9.

## 3. Base, per repo

Every line reference in these plans is to a tag or commit, never to a working tree. The module clones under `repos/work/` sit on unreleased branches; read them with `git show <ref>:<path>`.

| Repo | Ref the plans cite | What the build starts from |
|---|---|---|
| safe_smart_accounts (accounts) | tag `1.0.0-alpha12` = 2ff1193 | **the accounts lane's next release** (alpha12 plus their fix against RESEND-RULE-1128). It does not exist yet. Every first-red test is written at that release's tip; if a line cited here moved, the builder re-reads it there and says so. |
| group_treasury (fund) | 2417822 (branch `vfr-p39-payment-page-frame`, being tagged by the chief) | that tag |
| safe_governance (voting) | 4d2ae9b (branch `vfr-p39-offer-returns`, being tagged) | that tag. No file of it is changed by these plans (39-10, row 33). |
| the site repo | hub main 12b207628 | hub main. One Door's module `localnodes_payment_decision` is not on main: it is on `origin/p44-payment-decision-link` (21fa7c535) and is held out of every cut. |

Not in alpha10 to alpha12, and not reused: this lane's coverage switch 18f2dba, send hold eaa6624, attempt record ae894ee. Reused from the unreleased line: only the offer-return and frame commits inside the fund and voting tags above.

One branch per repo per unit, from the base above, named `send-again-u<N>` (accounts and fund; no voting branch).

## 4. Words used in these plans

- **The number**: the fund's own count that gives each payment one place in line (the code's `nonce`). Visitors read "place in line" (draft) or nothing.
- **The fee account**: the community's account that pays sending fees (the code's sponsor, module gas_sponsor).
- **Known on its way**: the payment is `pending` and has a stored send hash. This is the only state that refuses another send (409).
- **A note**: a record that a send was started and nobody knows whether it went out. It changes what the page says. It never refuses a send.
- **Send open**: `ReceiptStatusUpdater::sendOutcomeOpen()`: known on its way, or a note. Its readers are the code that would delete or end a payment; they keep refusing.

## 5. One function decides the state (plan 39-10 adds it; 39-13 draws from it)

New service in accounts: `safe_smart_accounts.send_state`, class `Service\SendState`, method `for(SafeTransactionInterface $payment, AccountInterface $viewer): array` returning `state`, `mode`, `until` (Unix time or NULL), `cause` (a refusal kind or NULL) and `noted` (bool). It is the one input for the payment page (`Ui\PaymentView`), the fund page's row (`GroupTreasuryController`), the data and status answers, the pre-check, and the browser's send code. No second copy of any rule below lives anywhere else.

**Who may send is its own question, not the page's access check.** `SendState::maySend(payment, viewer)`: the viewer is a current approver of the fund, or the person being paid (F40), and is given the payment's details today. alpha12's `transactionApiAccess()` is not this rule: it also lets in the account record's owner and an administrator (`SafeTransactionController.php:1065-1099`), and it has no branch for the person being paid. 39-10 Task 1 reads whether the accounts release brings F40's check; if not, 39-10 Task 2 adds it. A person being paid who is not given the payment's details today (not a member of the group) gets nothing new for the pilot; the approvers send for them (the laptop lead, 28 November; todo on hub main: `.planning/todos/pending/2026-11-28-a-payee-outside-the-group-cannot-open-or-send-their-own-payment.md`). F40 is the rule for a **group fund's** payment. Who may send a **personal account's** payment stays today's check, unchanged (39-10 rule 6).

`mode` is who sends, for this viewer, at this moment: `community` (Send asks the fee account), `own_wallet` (the viewer's wallet sends; the stored approvals are handed to their browser) or `wait` (the viewer may not send, or nothing can be sent).

States, decided in this order (first match wins):

| # | State | When | Screen | Who may send |
|---|---|---|---|---|
| 1 | `paid` | stored status executed | no picture for the payment page (One Door screen 16 is the decision's page); drawn inside the UI contract with the same parts (39-13) | nobody |
| 2 | `spent` | the payment's stored status is not cancelled (a cancelled payment is state 3 whatever used its number, as released `PaymentState.php:155-172` already orders it), and the number was used by something else (today's `replaced`, after the public-record search), or the payment ran and failed with its number used | no picture for the payment page (r6 is the decision's page); drawn inside the UI contract with the same parts; built in 39-14 | nobody |
| 3 | `cancelled` | stored status cancelled, and the search has not found this payment's own successful run (which is state 1) | no picture; drawn inside the UI contract with the same parts (39-13). Its sentence: “This payment was stopped. No money moved.” (the laptop lead, 28 November), never the spent screen's | nobody |
| 4 | `being_sent` | known on its way | redraw r2; members r5 | nobody (409 for all) |
| 4b | `held_back` | the rule the send addresses ask first refuses this payment today (`DirectPaymentRule::checkTransaction()`, which asks One Door's decision check: the decision was withdrawn, or the fund pays by vote. A stop saved in One Door's clearing step does **not** refuse the original as built: that is the one-door lane's failing test, not a claim of these plans) | no picture; drawn inside the UI contract with the same parts (39-13); the released refusal line is its sentence | nobody (the same refusal the addresses give) |
| 5 | `not_ready` | fewer approvals than needed, or an earlier payment is first | today's built states, unchanged | nobody |
| 6 | `tries_used` | the fee account's tries for this payment are used up, and the free-again time has not passed (39-11) | redraw r4; members 1c | F40's people, `own_wallet` |
| 7 | `offer` | the fee account's last answer for this payment at this number was a definite refusal (39-12) | cover-the-fee canvas 1a, 1b and the two caption states; members 1c | F40's people, `own_wallet` |
| 8 | `may_be_out` | a note exists | redraw r3; members 1c | F40's people, `community` (or `own_wallet` where the fund is not covered) |
| 9 | `failed_resend` | the last send was dropped, or it reverted and the number is unused | redraw r1; members 1c | as 8 |
| 10 | `ready` | none of the above | One Door screen 15 (approved); members 1c | as 8 |

**Before any of states 6 to 10 is answered, the fund's current number is read from the public record.** If the payment's number is used, the state is `being_sent` ("checking") until the search has said what used it, then `paid`, failed with its number used, or `spent`; never a sendable state (the laptop lead's line of 28 November, in full in 39-14 Task 0).

**The cancelled payment's sentence says "No money moved", which is a statement about money, so the same read comes before it.** Number unused: the sentence is shown. Number used: nothing about money is said (the page reads "checking", as above) until the search has said what used it; if that was this payment's own run (someone already held the approvals: section 12) the payment is paid and reads so; if it was something else, the sentence is true and is shown. His sentence was given without this case; reading it this way is this plan's, and is in the report to the chief.

An unused number says that no money has moved; it does not say none can. So 39-10 Task 1 first reads, at the accounts release, every path that sets a payment to cancelled and whether any of them can leave a fully approved payment's approvals usable (at 2417822 the fund's withdrawal refuses an open send and skips a payment that has signatures, `group_treasury.module:943-952`). If such a path exists, that case reads "checking" and goes to the chief as text before the sentence is built for it; no wording is made up here.

`noted` is TRUE whenever a note exists, also in states 6 and 7. **There is no drawn screen for "tries used up" or "the fee account refused" while a note exists** (the earlier send may still land, so covering the fee yourself may cost the person one fee for nothing). The laptop lead, 28 November: states with no drawing are drawn inside the UI contract with the same parts, with no owner round. So 39-13 Task 1 draws this one there; the starting point is r3's two sentences above r4's or 1a's block.

A site without the fee module, or with covering exactly off, never reaches states 6 or 7 through the fee account; `mode` is `own_wallet` for F40's people in states 8 to 10 (today's not-covered path). Every state test runs both ways (with a stand-in fee service, and without the fee module).

## 6. What each of alpha12's hold sites becomes

alpha12 holds a payment whose fee-account send has an unknown outcome (`ReceiptStatusUpdater::HELD_COLLECTION`, written only by `SafeTransactionController::executeSponsored()` at :770). Every place that reads or writes it, and what it does after 39-10:

| Site at 1.0.0-alpha12 | Today | After |
|---|---|---|
| `SafeTransactionController::executeSponsored()` :769-776 | unknown outcome: `hold()`, answer 202 `held: true` | writes a note, answers 202 with `maybe_out: true`, for a group fund and for a personal account alike (one rule: the laptop lead, 28 November). |
| same, :723-725 | a held payment: 202 again, the fee account not asked | a note: goes on to ask the fee account (through 39-11's limit). |
| `executeTransaction()` :527-533 (a wallet's hash report) | held: 409 | note: no refusal. |
| `precheckSend()` :658-660 | held: 409 | note: no refusal. A go-ahead writes a note (who, own wallet). |
| `ReceiptStatusUpdater::openSiblingSend()` :393-420, through `nonceSendOpen()` | another payment at the number that is sent **or held**: 409 `NONCE_BUSY` | refuses only for another payment **known on its way**. A sibling with only a note does not refuse. New method `knownInFlight()`; `sendOutcomeOpen()` is not used on the send path any more. No hold is left that refuses, on either kind of account. |
| `ReceiptStatusUpdater::sendOutcomeOpen()` :361-369 | hash, or held | hash, or note: **same meaning, "a send may be in flight"**. Only for a payment whose stored status is `pending` (:362); a failed payment that is sent again is first made pending (39-10 rule 7), so the note counts. Readers unchanged: fund module `_group_treasury_withdraw_changes()` (`group_treasury.module:943` at 2417822), voting module `MembershipRunner` :552 and `SendHolds` :338 (4d2ae9b), One Door `PaymentLife` :124 and `Expirer` :127 (21fa7c535). |
| `PaymentState::evaluate()` :189-197 | held: key `waiting_confirmation`, `send_held` set | note: `send_noted` set, and the key is decided as if no hold existed (`ready`, `waiting_earlier`, ...). `waiting_confirmation` is left to a stored hash and to the below-the-number search. |
| `PaymentView` `heldLine()` and the `waiting_confirmation` panel | "This can take a few minutes." and later lines | not rendered any more: every such record is a note and the page is r3 (39-13), on a personal account's page as on a group fund's. |
| `alertIfHeldTooLong()`, `alertHeldSends()` (cron), `HELD_HOOK`, the fund module's `HeldSendNotifier` and mail, the voting module's hook | after 15 minutes the organizers are told once | kept for a note as it is: a payment that sits in "may still be on its way" and nobody sends again is worth one mail. The mail's words are true for a note ("It may still go through.") and are not changed. The times never end a note and never decide a send. |
| `alertIfHeldTooLong()` :469, :490 and `heldRecord()` :529-537 | rewrite and read the record with three keys only | keep every key of a note (`kind`, `uid`, `way`, `nonce`) through each rewrite and read. Test: 39-10. |
| `safe_smart_accounts.module:49-57` (entity delete access) | refuses to delete a payment whose send is open | unchanged; a note keeps it refusing. Tested through the real delete access, not the helper. |
| `PaymentState::line()` :264 (the page's "next in line") | waits behind a sibling that is sent **or held** | the same new sibling rule as the send path (`knownInFlight()`). |
| One Door `Expiry/Clearing.php:229-232` (21fa7c535) | reads `HELD_COLLECTION` **directly** (not through `sendOutcomeOpen()`): refuses to clear while a record exists | unchanged by us. A note is a record there, and a note never ends by itself (section 12), so **while a note stands the one stop that exists refuses**. Stated in section 12 and sent to the chief as text for the one-door lane. |
| One Door `Expiry/Expirer.php:185` | a second `sendOutcomeOpen()` reader | unchanged. |
| `forgetTransaction()` :311-323 | drops the hold with the payment | also drops 39-11's tries and 39-12's last answer. |
| `applyExecution()` :1304 | a stored hash ends the hold | the same line ends a note. |
| `settleReplaced()` :1492, :1541 | the number moved: ends the hold | ends a note. |
| `safe_smart_accounts.settings: send_hold.*` | two times for the wording and the mail | unchanged. |

A note is the same key-value record as today's hold with added keys (`kind: note`, `uid`, `way`, `nonce`), in the same collection. A record without `kind`, on a site moved from alpha12, reads as a note, whichever kind of account its payment belongs to: no hold is left. So an existing site needs no update function and no migration (project rule: none is written); 39-16's existing-site leg proves it.

## 7. What ends "being sent" (r2)

r2 is a stored hash. At alpha12 it ends in four ways, all from the public record, none from a clock:

1. the receipt is read: paid, or failed (a reverted send keeps the number unused and reads r1; `REVERTED_COLLECTION`);
2. no node knows the send any more, `ChainTiming::dropAfterBlocks()` blocks after it was first looked for, and the number is unused: the hash is cleared and the page reads r1 (`checkDropped()` :1379-1416, `DROPPED_COLLECTION`). The count is of blocks on the public record, not of time on the site;
3. the same, but the number moved: the payment's own run is searched for and read, else it is failed;
4. the number moved with no hash known: `settleReplaced()`.

Two cases stay in r2 at alpha12 and are closed or stated here:

- **A receipt that is for another payment** (the reported hash is real but not this payment's: `ReceiptVerifier::UNVERIFIED` with a receipt present). Today the hash is kept and re-checked forever. 39-10 Task 4 ends it: once the receipt is read and is not this payment's, the hash is cleared; with the number unused the page reads r1. This is triage row 32's case.
- **A stored send first looked at late** (second pass, HIGH; alpha12, released). `checkDropped()` starts its watch at the first re-check (:1387-1394) and searches for the payment's own run only from that block minus the drop count (:1424). A person who reports a hash, speeds the send up in their wallet and comes back hours later can have a paid payment read as failed (:1437-1445). `settleReplaced()` searches from a bound taken at the payment's creation (:1516-1519) and does not have this fault. 39-14 Task 0 closes it before any "spent" state or copy is built.
- **A stored send that a node still knows, after something else used the number.** `checkDropped()` returns at :1399-1401 before it reads the number, and `settleReplaced()` skips a payment with a hash (:1483). It stays "being sent" until no node knows the send. Stated in the threat section.
- **A send a node still holds but nobody mines** (a fee set too low). It stays r2 and nobody can send again, by rule (ii). It ends when the sender's wallet or the fee account raises or drops it. Safe's own app does the same and offers "speed up" only to the sending wallet. This is stated in the threat section, not fixed: ending it by the clock would be a timer deciding a send.

## 8. Screens and words

**The redraw is accepted by the laptop lead (28 November); the owner sees it for a yes or a change.** `~/Code/localnodes/lead-handoff/stuck-send-redraw-1128/` now draws r1 to r7: its stop link and confirm screen (r8) were taken out on his word the same day. The cover-the-fee canvas `~/Code/localnodes/lead-handoff/pay-it-yourself-canvas/` sections 1 and 1c (1a, 1b, 1c) are the "harder states" the owner said to build (RESUME-1128 item 4); its sections 2, 3 and 3b are replaced by the redraw. Approved by the owner: One Door screen 15 (the ready payment page), screen 16 (the decision's page once paid; not a payment page), and 17b's button "Clear this payment". The marks fixed and draft below stay as the canvas notes have them: accepted is not the owner's yes, and a word he changes is changed here and in the contract.

So in these plans:
- every page task may be planned on the accepted redraw; none waits for a further word of the laptop lead;
- the UI design contract (`/gsd-ui-phase`) is the **first page task** (39-13 Task 1), written from the canvas files before any page is built. It also draws, with the same parts and with no owner round, every state that has no picture (list below);
- the server tasks (state, refusals, counts) carry no visitor words except the ones marked fixed below;
- nothing is built before the accounts release (section 3).

Each word lives once, as a constant; tests pin the constants against this table. **fixed** = from an approved screen, a ruling or the released page. **draft** = the redraw's wording, accepted by the laptop lead with the redraw and not yet by the owner.

| Screen (file) | Words | Status |
|---|---|---|
| r1 `r1-failed-*.png` | "The last try to send this payment didn’t go through, so no money moved. It can be sent again." | fixed (`PaymentView.php:647` at alpha12) |
| r1 | button "Send the payment" | fixed (screen 15) |
| r2 `r2-being-sent-*.png` | "Waiting for the public record to confirm this payment." | fixed (`SafeTransactionController.php:805`) |
| r2 | "This usually takes a few minutes. You don’t need to do anything." | draft |
| r5 `r5-member-being-sent-*.png` | "Approved. Being sent." | draft |
| r5, 1c | "The fund’s approvers and the person being paid can send this payment." | fixed (F40) |
| 1c `1c-member-*.png` | "Approved. Waiting to be sent." | fixed (canvas answer 2 (a), 11-26) |
| r3 `r3-may-still-be-out-*.png` | "A send of this payment was started, and the site can’t tell yet whether it went out." | draft |
| r3 | "If it didn’t, you can send it again. Sending again can never pay twice: only one send of this payment can ever go through. If the first send went out after all, one small fee may be spent." | draft (that it cannot pay twice is ordered; the wording is not accepted) |
| r3 | button "Send it again" | draft |
| r4 `r4-tries-used-up-*.png` | "The community’s fee account has already tried to send this payment 3 times in the last hour. You can cover the fee yourself and send it now, or it can be sent again after @time." | draft |
| r4, 1a, 1b | "You need a little ETH in your own wallet to cover the fee." (the coin’s symbol from the network’s setting) | fixed (canvas answer 1) |
| r4, 1a, 1b | button "Cover the fee yourself" | fixed (F39) |
| 1a `1a-not-answering-*.png` | "The community’s fee account isn’t answering right now. You can cover the fee yourself and send it." | fixed (F44) |
| 1b `1b-run-out-*.png` | "The community’s fee account has run out for now. You can cover the fee yourself and send it." | fixed (F44) |
| caption state, limit | "The community’s fee account has reached its limit for now, so it can’t cover the cost of sending this until @time." + "You can cover the fee yourself and send it." | first sentence draft, second fixed (F44) |
| caption state, not set up | "The community’s fee account doesn’t cover payments on this site yet. You can cover the fee yourself and send it." | fixed (canvas answer 3 (b)) |
| r6 `r6-spent-*.png` | badge "Can no longer be sent" | **draft** (it is screen 21a's badge, and 21a is not approved: `pay-it-yourself-canvas/NOTES.md:25`; an earlier line here called it fixed and was wrong) |
| r6 | "This payment can no longer be sent. Another payment from the fund went out in its place, so the approvals given for this one can’t be used." | draft |
| r6 | button "Propose it again" | fixed (approved 17c) |
| r7 `r7-prefilled-copy-*.png` | "Filled in from the earlier decision “@title”, whose payment could no longer be sent. Check it and propose it." | draft; the rest is One Door screen 3 (fixed) |
| "How this works" on r1 and r3 (`index.html`, constant `howAgain`) | "A payment can go out only once: the group fund gives each payment its own place in line, and once anything is sent in that place, nothing else can be. So when a send fails or can’t be confirmed, the same approved payment is simply sent again. No new decision is needed and nobody signs again. If the first send went out after all, the second one does nothing except cost one small fee." | draft |
| "How this works" on r4 | "Sending a payment has a small fee, which the community’s fee account normally covers. So that a payment that keeps failing can’t use up the fee account, it tries the same payment at most 3 times in an hour. After that, the people who may send this payment (the fund’s approvers and the person being paid) can cover the fee from their own wallet, or wait. The $240.00 still comes from the group fund, with the approvals already given. Ordinary members are never asked to pay." | draft |
| "How this works" on r6 | "Each payment has its own place in the fund’s line. When something else went out in that place, this payment can never be sent, and the decision is closed. “Propose it again” opens a new decision with everything filled in, so the house can agree to it again." | draft |
| "How this works" on 1a and 1b (`pay-it-yourself-canvas/index.html:159`) | "Sending a payment has a small fee. The community’s fee account normally covers it. When it can’t, the people who may send this payment (the fund’s approvers and the person being paid) can cover the fee from their own wallet. The $240.00 still comes from the group fund, and only with the approvals already given. On this practice site the fee is paid in practice coin of the test network, with no value. Ordinary members are never asked to pay." | draft (`NOTES.md:46`) |
| r6 | "Agreed on 25 November" and "Pays $240.00 to Northside Repairs." (the decision page’s own lines and data) | the one-door lane's page; not pinned here |
| a cancelled payment (no picture; drawn inside the UI contract) | "This payment was stopped. No money moved." | fixed (the laptop lead, 28 November); shown only after the number read (section 5) |
| One Door screen 16 (the **decision's** page, not the payment page) | "Paid @amount to @payee on @date." | fixed (approved); the one-door lane's page; not rendered by any plan here |

**The canvas files rule, character for character.** The Words column above is typed as the canvas files have it, with their curly apostrophes and quotation marks (’ “ ”); sources: redraw `stuck-send-redraw-1128/index.html:145-160` (the constant block `W`) and :162, :201, :215 (the "How this works" texts); cover-the-fee canvas `pay-it-yourself-canvas/index.html:147-151`, :159 and, for the two caption states, the caption at :241 (the same two texts stand in `NOTES.md:44-45` with straight apostrophes; the canvas page rules, and an earlier line here wrongly said they exist only in the notes). Line numbers of the redraw are as the folder stands after the change of 28 November; it is not in git. Where a sentence is marked fixed from released code, the released string has a straight apostrophe (`PaymentView.php:647`: "didn't") and the canvas a curly one: that is a difference between built and drawn, and it is the contract's to settle, not waved through here. The tests of 39-13 are written from the canvas files and the contract, never from this table, and a row missing here is not thereby approved or exempt.

The lines every payment-page screen shares, as the redraw draws them (`stuck-send-redraw-1128/index.html:165-168` and :175; sample data in italics is the payment's own): "Payment to *Northside Repairs*"; "**Practice mode:** no real money moves here."; the amount; "Carries out" with the decision's title; "Approved" with "*Avery, Maya* · 2 of 3 · enough"; "Back to the group fund". They are not approved as a set: the practice line and the back link are additions to approved screen 15, and the released page differs in its title and details (39-13, "Differences already known").

**States with no picture** (the laptop lead, 28 November: "the lane draws them inside the plan's UI contract with the same parts, no owner round"). Each is a line of 39-13 Task 1 and is built by the plan named:

| State | Drawn in the contract from | Built in |
|---|---|---|
| a note together with a refusal or used-up tries (`noted` in states 6 and 7) | r3's two sentences, r4's or 1a's block | 39-13 |
| a cancelled payment | the panel and the badge; the sentence above | 39-13 |
| the paid payment page | screen 15's top; the released "Payment sent." line as the starting point | 39-13 |
| a payment the rule refuses (`held_back`) | the panel; the released refusal line | 39-13 |
| the changed badges in the fund page's payments table | the badge; one name per state, the same as the payment page's | 39-13 |
| the spent payment page | the badge and r6's sentence (draft) | 39-14 |

Stock components only (R4): the group frame, Open Social's alert, the panel, its buttons, the "How this works" disclosure, the badge. No new stylesheet rule in any plan.

## 9. Register F42 to F53, one line each

| Row | Here |
|---|---|
| F42 (down is decided by the answer to an actual send; a "can't tell" status asks the fee account) | **Kept**, 39-12 Task 1. |
| F43 ("maybe sent" stays strict; the do-nothing payment is the way past) | Reads as **replaced** by morning ruling 1 and the answer (a) to Question 1. Not mine to record: to the chief as text (section 11, point 5). |
| F44 (the two cause sentences) | **Kept**, 39-12 and section 8. |
| F45 (the offer goes to F40's people) | **Kept**, 39-12. |
| F46 to F49 (the voting module's steps without the fee module) | **Out of scope here.** Their plan was 48-01 to 48-05, which are not built. They have no plan now: to the chief (section 11, point 6). |
| F50 (a new sign-up site still fails its ready check while the fee service is down) | Out of scope; nothing here touches it. |
| F51 (a wallet that refuses: the browser may report it with the attempt's id, which frees the number; the coin sentence) | The coin sentence is **kept**. There is no attempt id and nothing to free now. 39-10 Task 3 proposes the same report clearing the person's own note; to the chief as text (point 5). |
| F52 (the organizer's do-nothing replacement always offers paying yourself) | The organizer's strict step is gone, and no stop is built here. The stop's own fee rule is plan 44-12's. To the chief as text (point 5). |
| F53 (a missing or broken covering setting makes Send ask the fee account) | **Kept**, 39-12 Task 1. |

## 10. Triage rows 23 and 29 to 33: what each becomes

| Row | The finding (old plan) | What it becomes here | The test that holds it |
|---|---|---|---|
| 23 | The mark "the organizer sent it themselves" is never cleared; a dropped wallet send sticks the payment for good. | No such mark exists. A wallet go-ahead leaves a note, and a note never refuses a send. A reported wallet hash that is dropped is cleared by the public record (section 7, way 2). | 39-10 `SendAgainTest::testANoteNeverRefusesASend` with its mutation (make the note refuse: red); `testDroppedWalletSendCanBeSentAgain` (39-10 Task 2; alpha12's `SendReconcileTest::testDroppedAtTheSameNonceCanBeSentAgain` is its base) and `testAFailedPaymentSentAgainKeepsItsNote`. |
| 29 | The do-nothing payment as the way out made nothing in common cases and could be clicked past. | There is no way-out step. Sending again is the ordinary send. The do-nothing payment is only One Door's clearing step, as built, and is never needed to send. `createNonceFiller()` is not called by any plan here. | 39-10 `testSendAgainNeedsNoOtherStep`. |
| 30 | After a blocker was closed as used, a retry could ask for a second send at a spent number; a reverted send could not be tied to its number. | No attempts are settled. A send at a spent number is refused because the fund's number is read from the public record when the person sends (the accounts release's point (v) and (iv) tests; quoted, not redone). A reverted send is tied to its payment by its own receipt (`REVERTED_COLLECTION`, alpha12). | The accounts release's tests, named in 39-10 Task 1; 39-10 `testSpentNumberIsRefusedAtSendTime` only if theirs does not already pin it. |
| 31 | Existing receipt checks cleared an old stored send before the new code adopted it. | Nothing is adopted. A receipt check clearing a dropped hash is now the wanted path to r1. | 39-10 `testDroppedWalletSendCanBeSentAgain`; 39-16's existing-site leg (a pending send across the move to the new code). |
| 32 | A replayed hash report left an attempt open and skipped a clean-up step. | No attempt can be left open. A report of a hash already recorded for any payment of the fund is refused (new, 39-10 Task 4). A hash that turns out to be another payment's is cleared when its receipt is read (section 7). A refusal leaves nothing behind. | 39-10 `testAHashAlreadyRecordedForTheFundIsRefused`, `testAReceiptForAnotherPaymentEndsBeingSent`. |
| 33 | Clearing the old send holds made the voting set-up and membership runners loop; old holds unseen by the accounts senders. | The voting module is not changed and its holds (`safe_governance.send_holds`) are neither read nor written. Its runners never call the accounts hold (checked at 4d2ae9b: every `->hold(` there is `SendHolds`). `sendOutcomeOpen()` keeps its meaning, so `MembershipRunner` :552 and `SendHolds` :338 behave as today. | 39-10 `testVotingHoldsAreUntouched` (kernel, with safe_governance installed); the voting suites green and unchanged on the unit's refs (39-16). |

## 11. The open points and their answers (the laptop lead, 28 November; his words in `chief/STUCK-SEND-REDRAW-ACCEPTED-1128.md`)

1. No drawn screen for "tries used up" or "the fee account refused" while a note exists. **Answered:** drawn inside the UI contract with the same parts, no owner round (39-13 Task 1).
2. A cancelled payment read as the spent screen in the redraw's notes. **Answered:** its own sentence, "This payment was stopped. No money moved.", never the spent screen's. No copy is offered for it. (The redraw's notes are corrected.)
3. Personal accounts. **Answered:** one rule for personal accounts and group funds. 39-10 rule 6 is changed, with its tests.
4. and 11. The gaps between "Stop this payment for good" and the built clearing flow. **Answered:** the link and its confirm screen are out for the pilot. The only stop of a payment is One Door's existing clearing step as built (the fund's approvers, after the window); its open finding, that a saved stop does not make the site refuse the original, stays that lane's failing test. 39-15 is kept as a record only.
8. "3 resends" or 3 sends. **Answered:** 3 sends by the fee account in 60 minutes, the first included, as the plans have it.
9. A payee outside the group. **Answered:** nothing new for the pilot; the approvers send. Todo on hub main: `.planning/todos/pending/2026-11-28-a-payee-outside-the-group-cannot-open-or-send-their-own-payment.md`.
10. The voting module's own sends are not counted by the limit. **Answered:** accepted as a known limit, one extra small test-network fee, with the todo `.planning/todos/pending/2026-11-28-the-fee-accounts-hourly-limit-does-not-count-the-voting-modules-own-sends.md` on hub main (39-11, "Known limit").
- The payment page's differences 5 to 8 from approved screen 15. **Answered:** the send-again builder closes them (39-13 Task 2b); for 8, the fund's public-notice control goes on the fund's settings page (his answer the same day). Differences 1 to 4 have no answer and stay listed there.

Still open, for the chief:
5. Register: F43, F51's attempt id and F52 rest on things now replaced (section 9).
6. F46 to F49 have no plan now.
7. On a reverted send with a later payment waiting, alpha12 proposes a do-nothing payment at the same number by itself (`applyExecution()` :1313-1320). Under resend first the reverted payment is also sent again at that number, so two payments wait for one number and the approvers could sign the wrong one. This is in the accounts lane's fix (points (iv) and (v)); the plans here assume their release settles it and 39-10 Task 1 lists it as a thing to read there.
12. The late-first-look fault in released accounts code (section 7) is for the accounts lane as well as for 39-10 Task 4b: it exists on sites today, whatever this plan does.
13. (new, 28 November) While a note stands, One Door's clearing step refuses (section 6), and a note never ends by itself. With the stop link out, this plan no longer touches that; the one-door lane should know it.
14. (new, 28 November) The cancelled payment's sentence and a used number (section 5): the reading there is this plan's, not his words.

## 12. Threat section (stated, not fixed)

- **A stop is final only once it goes through.** The approvals already given work for anyone who holds them while the number is unused, and covering the fee yourself hands them to an approver's or the payee's browser. A payment that was cancelled or whose decision was withdrawn could therefore still go out once, until something has used the number. The site refuses to send a cancelled payment and one whose decision was withdrawn (state 3, state 4b); it cannot stop someone who already holds the approvals. Accepted by the laptop lead, 11-28. The payee is the person being paid, so the money can only reach the person the group approved.
- **These plans build no stop.** The only stop of a payment is One Door's existing clearing step as built (the fund's approvers, after the window); its open finding, that a saved stop does not make the site refuse the original, stays that lane's failing test. Until that test is green, an original whose stop was saved and not yet through can still be sent from the site by an approver; these plans neither cause nor close that.
- **While a note stands, that stop refuses** (`Expiry/Clearing.php:229-232` reads the record directly), and a note never ends by itself. Sending again is open to the people who may send, which is the way a note ends.
- **Sending again never pays twice.** The public record lets one payment through at a number.
- **Sending again can waste fees.** Each send that reaches the public record and loses the race costs its sender one fee. The fee account can pay for at most 3 sends of one payment through the payment page in any 60 minutes, and all 3 can be wasted (three sends that revert, or three that lose to a send the person then covers themselves): at most 3 fees per payment per 60 minutes. (An earlier line here said 2 and was wrong.) The voting module's own runner sends are outside this count (section 11, point 10). A person covering the fee themselves is not limited and can waste their own.
- **The limit is per payment.** Many payments can each use their 3. The fee service's own limit stays the backstop and is not changed.
- **The limit can be used up on purpose.** Anyone who may send (an approver or the payee) can press Send three times and force the others to cover the fee or wait up to an hour. They are the people already trusted with the payment; the harm is a delay or one small fee.
- **A send held by a node but never mined keeps the payment in "being sent"** (section 7). Nobody can send again until the sender's wallet or the fee account raises or drops it. Not ended by a clock, by rule.
- **A stored send can stay "being sent" after the number was used by something else**, while any node still knows the send (section 7). Nothing is paid twice; the page is late.
- **A note never ends by itself.** While it stands, the code that would delete or withdraw the payment refuses (section 6), so an approver-change withdrawal or a membership discard waits until the payment is sent or the number moves. Sending again is always open to F40's people, so nobody is stuck; the wait is the price of never deleting a payment that might still land.
- **A person can claim a wallet go-ahead and send nothing.** That leaves a note and the page reads "may still be on its way" for everyone. It refuses nothing and costs nothing.
- **Private data.** No plan adds a field to any answer for a person who is not given the payment's details today; `refuseOutsiders()` stays first on every answer. The note's `uid` is never shown or sent to a browser.

## 13. Review and gate

- Codex reads these plan files, then a second pass in a fresh session on the same written brief (`.chief-reviews/send-again-plan-codex-brief.md`), which carries the rating paragraph from `chief/review-note.md` word for word and the canvas line with which screens are approved and which are draft. Outputs: `.chief-reviews/send-again-plan-codex-read.md` and `-codex-second-pass.md`. One fix round on the plan. A HIGH after it goes to the chief as text before any change.
- The Gemini prompt is written at `.chief-reviews/send-again-plan-gemini-prompt.md`; the read is owed (money change) and gates no test-network site.
- Then the build, unit by unit, each: first-red tests saved under `/home/dev/executor-runs/39/p39-hold/resend/`, green suites on its refs, Codex twice on the code. Then 39-16. Nothing is turned on at a site until the laptop lead says so.

## 14. Rule, test, mutation (added in the fix round)

Every rule has a test that is red before its change and one mutation that turns it red again. Tests that only keep released behaviour are marked "guard" and are not claimed as first-red. For rules the accounts release brings, 39-10 Task 1 records that release's test **and its mutation evidence**; a rule with a test but no mutation there gets one here.

| Rule | Plan | Test | Mutation |
|---|---|---|---|
| A note never refuses a send, a pre-check or a report | 39-10 | `testANoteNeverRefusesASend`, `testANoteNeverRefusesAWalletSend` | the note made to refuse |
| A wallet go-ahead writes a note, and the page state follows | 39-10 | `testAWalletGoAheadLeavesANoteAndTheStateSaysSo` | the write removed |
| Known on its way refuses everyone | 39-10 | `testKnownOnItsWayStillRefusesEveryone` (guard) | `knownInFlight()` always FALSE |
| Who may send, at the time (F40) | 39-10 | `testWhoMaySendIsCheckedOnTheResend` (through the router: member payee, former approver who still owns the record, ordinary member, administrator, outsider) | `maySend()` replaced by the page's access check |
| A failed payment sent again becomes pending first, and its note counts | 39-10 | `testAFailedPaymentSentAgainKeepsItsNote`, `testRevertThenUnknownRetryThatLandsIsFoundPaid` | the transition removed |
| A note keeps every key through the alert | 39-10 | `testTheAlertKeepsTheNoteWhole` | the old three-key rewrite |
| An older note outlives a later definite refusal | 39-10 | `testANoteEnds` | every note dropped on any refusal |
| A recorded hash is refused for another payment | 39-10 | `testAHashAlreadyRecordedForTheFundIsRefused` | the refusal removed |
| A receipt for another payment ends "being sent" | 39-10 | `testAReceiptForAnotherPaymentEndsBeingSent` | the clean-up removed |
| The voting module's holds and runner behaviour are unchanged | 39-10 | `testVotingHoldsAreUntouched`, `testAVotingRunnerWithANotedBatchPaymentBehavesAsToday` | `sendOutcomeOpen()` made to ignore a note: the runner's discard and the hold's alert assertions in `testAVotingRunnerWithANotedBatchPaymentBehavesAsToday` must turn red |
| 3 in any 60 minutes, counted before the ask | 39-11 | `FeeTriesTest` (ten tests) | five, listed there |
| Three sends that all fail, then a fourth is refused | 39-11 | `testThreeFailedSendsThenTheFourthIsNotAsked` | the count taken only on success |
| Ask on "can't tell" and on a missing setting | 39-12 | the two tests | the short stop restored; sponsoring only on exact TRUE |
| The offer's five conditions | 39-12 | `FeeOfferTest` | one per condition: no hash since, the number, the free-again time, the audience, a later answer replacing it, kept across a wallet refusal |
| "No money moved" never while a send is out | 39-13 | `testNoMoneyMovedIsNeverShownWhileASendIsOnItsWay` | r1's sentence shown in `being_sent` |
| "Not sent" is never decided from the hash alone: the number is read first | 39-10 rule 8 and Task 4b | `testNotSentIsNeverDecidedFromTheHashAlone`, `testTheNumberIsReadBeforeAnySendableState` | the number read removed; a used number allowed to read `failed_resend` |
| A paid payment is never read as unpaid by a late first look | 39-10 Task 4b (written out in 39-14 Task 0) | `testALateFirstLookStillFindsTheSpedUpSend` | the narrow search range restored |
| Spent is only a number used by something else | 39-14 | `testSpentIsOnlyANumberUsedBySomethingElse` (through the real paths) | spent read from a failed status alone |
| A paid payment offers no copy | 39-14 | `testPaidIsNeverSpent` | the paid check removed |
| A note never refuses a send on a personal account either; an old hold reads as a note | 39-10 | the same tests, run for both kinds of account; `testAnOldHoldReadsAsANote` | a personal account's record made to refuse again |
| A cancelled payment reads its own sentence, never the spent one, and never before the number is read | 39-13 (the read: 39-10 Task 4b) | `testACancelledPaymentReadsItsOwnSentence`, `testACancelledPaymentSaysNothingAboutMoneyBeforeTheNumberIsRead` | the spent sentence shown for a cancelled payment; the number read skipped for state 3 |
| The payment page matches approved screen 15 in its title, details, approvals line and controls (differences 5 to 8) | 39-13 Task 2b | `SendStateWordsTest::testTheReadyPageIsScreenFifteen` | the released title put back |

No row here is the stop's: 39-15 is out for the pilot, and the test that a saved stop refuses the original is the one-door lane's.
