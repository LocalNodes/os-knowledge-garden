# Phase 44 plan edits for the laptop lead's Q1 answer (register F42), for the chief

Not applied: phase 44's lane is building, so its plans are not edited here. Lines were read from hub `p44-payment-decision-link` @`906a97d0`, folder `.planning/workstreams/v4/phases/44-each-payment-links-to-a-decision-with-a-spent-total-per-deci/`.

The rule changes in one way. The offer to cover the fee yourself used to come only from a definite not-covered status. Now it also comes from the fee service's definite answer to an actual send: limit reached, can't pay, network not set up, or can't be reached with nothing sent. A "can't tell" status no longer refuses a send: Send asks the fee service. A status read alone still never makes an offer, except a definite not-covered. A "maybe sent" answer never makes an offer either; it is held, and the organizer's way out applies.

**Who is offered (F45 / F40):** the fund's approvers and the person being paid.

**The new causes' words (F44):**
- "The community's fee account isn't answering right now. You can cover the fee yourself and send it."
- "The community's fee account has run out for now. You can cover the fee yourself and send it."

**Plus F51 (Q10 (c)), worded by canvas answer 1 (11-26):** "You need a little ETH in your own wallet to cover the fee." (the network's own coin symbol in place of ETH).

**Changed 11-26 by canvas answer 7 (a):** on a clearing payment only the fund's approvers are offered; the earlier text of item 2 below offered the person being paid too.

## 1. 44-05-PLAN.md:63 (the "Dependency (explicit)" paragraph)

Replace:

> The rule as built: the person who may send is offered to cover the fee only on a definite not-covered answer, could-not-check waits, and nobody else is offered it

with:

> The rule as built (phase 48, register F42 and F45): the person who may send (F40: the fund's approvers and the person being paid) is offered to cover the fee on a definite not-covered status, or after the fee service's definite answer to an actual send of this payment (limit reached, can't pay, network not set up, or can't be reached with nothing sent), read from the send record at the moment. A "can't tell" status makes Send ask the fee service. It never makes an offer by itself. Nobody else is offered it.

Also in the same paragraph, the sentence "except rule A's one case: the person who may do the step, on a definite not-covered answer" becomes:

> except rule A's cases: the person who may send, on a definite not-covered status or a definite answer to a send

The successor refs this paragraph names (768999e, 9086ac9, ee7ec2f) become phase 48's refs once built. Tasks 2 and 3 check for `ownWalletRefusal()` and `SponsorCoverage::isGroupFund()`; both keep their names in phase 48 (48-06 adds `SponsorCoverage::offerFor()` and `sendMode()`).

## 2. 44-12-PLAN.md:206-209 (Task 3's behavior list, the clearing payment's offer; parked by F36, re-opened under F42)

- **:206 `testCoverTheFeeYourselfOnADefiniteNotCovered`.** Keep it, and add a data-provider row for each definite send answer:
  - The fee service answers the clearing payment's community send with limit reached, can't pay, network not set up, or can't be reached with nothing sent.
  - Then an approver of the fund who may send sees the matching cause sentence (F44's words for can't be reached and run out; canvas answer 3 (b) for network not set up) and "Cover the fee yourself" with "You need a little ETH in your own wallet to cover the fee." (the network's symbol), and can send.
  - With `covered` and a sent answer, there is no offer.
- **:207 `testCouldNotCheckWaitsAndRetries`.** Rename it `testCouldNotCheckAsksTheFeeAccount`.
  - With the status `not_said` or unreadable, Send asks the fee service (asked once). Nobody is offered anything before that answer.
  - A "maybe sent" answer holds the payment, with no offer.
  - The plain could-not-check sentence shows only while nothing has been asked yet. The canvas decides whether it still appears.
- **:208 `testNeverOfferedToAnyoneElse`.**
  - Same people, under every offer cause: a member who is not an approver, the fund record's owner who is not a signer, and a site administrator who is not a signer.
  - The clearing pays nobody: only the fund's approvers are offered (canvas answer 7 (a), 11-26). The original payment's payee is added to THIS list (never offered on the clearing).
- **:209 `testServerRefusesOwnWalletSendOutsideRuleA`.**
  - The pre-check and the hash report answer 403 for `not_said` before any send answer, for `covered` with no definite refusal on the send record, and for anyone outside F40.
  - They pass for F40's people on `not_covered` or after a definite send answer.
  - The precedence is phase 48's: `ownWalletRefusal()` comes before any busy check.

## 3. 44-10-PLAN.md G43-G45 (lines 163-165, the mutation rows for 44-12 Task 3)

- **G43:** "make the send step treat `not_covered` as could-not-check, so the offer disappears" gets a second mutation. **G43b:** make the offer ignore the send record's definite refusal kind, so the offer after a definite send answer disappears. Red test: `testCoverTheFeeYourselfOnADefiniteNotCovered`, data-provider rows for the send answers.
- **G44:** "make the send step and the own-wallet check treat `not_said` as `not_covered`" stays, and still expects no offer. **G44b:** restore the "can't tell" refusal before asking the fee service. Red test: `testCouldNotCheckAsksTheFeeAccount` (asked 0 times, expected 1).
- **G45:** "drop the may-do-the-step test from the offer and from the own-wallet check" stays. Its red test now also runs under a definite send answer.
- **Line 184:** "fewer than 53 guards" becomes 55, counting G43b and G44b.
- **Line 187:** "G43 to G45" becomes "G43 to G45 with G43b and G44b".

Each new row is conditional on 44-12 Task 3 having run, like G43 to G45.
