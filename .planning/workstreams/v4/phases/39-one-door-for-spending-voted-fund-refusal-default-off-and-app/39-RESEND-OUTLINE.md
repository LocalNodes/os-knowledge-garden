# Send again, and cover the fee yourself: outline of the smaller plan (28 November)

Outline only. No plan text follows until the chief's word on it, and no build until Codex has read the plan. Lane: cover the fee yourself (voted-fund-refusal, ctx_4b91510b17ec).

## Prior art (R2)

`p39-hold/stuck/SAFE-TOOLS-STUCK-SEND-1128.md`: Safe's contract, transaction service, wallet app and protocol kit.

- **Adopted:** the fund's number is the only thing that stops a double payment. A failed or dropped payment whose number is unused keeps its approvals and is sent again.
- **Adapted:** who may send is checked by the site at the moment of sending. While a known send is on its way, everyone gets a 409.
- **Skipped:** Safe's timers, and its per-browser pending flag.

## Base (checked 11-28 with `git merge-base --is-ancestor`)

- **Released accounts code:** alpha12 (2ff1193) already has:
  - the unknown-outcome hold (`ReceiptStatusUpdater::HELD_COLLECTION`);
  - `sendOutcomeOpen()`;
  - `createNonceFiller()`;
  - the fee offer joined in alpha11.
- **None of this lane's SSA branches are in alpha10 to alpha12:**
  - coverage switch 18f2dba;
  - offer returns d565e43;
  - frame 0a0ed72;
  - send hold eaa6624;
  - attempt record ae894ee.
- **The base is the accounts lane's next release** (alpha12 plus their fix against the resend rule).
- **Built, unreleased and now stopped** by triage ruling 8: send hold eaa6624 and attempt record ae894ee.
- **What the plan reuses from our unreleased line:** only the offer-return and frame commits the chief is tagging (fund 2417822, voting 4d2ae9b).

## What it replaces

- The send-hold plan 39-07 to 39-09 and phase 48's 48-01 to 48-05, which rest on the attempt record. Triage ruling 8 says they are not patched and not built.
- 48-06's offer is rebuilt without the attempt record.
- 48-07's walk on a local chain stays as the gate, with these states.

## Rulings it carries (by reference, not retyped)

- RESUME-1128 item 4.
- Morning ruling 1: resend first. A decision is spent only when its payment went out or its number was used by something else; then a prefilled copy is offered.
- RESEND-RULE-1128, points (i) to (v).
- The laptop lead's Question 1 answer (a), with the fee-account resend limit and the "cannot pay twice" sentence.
- F40, F41, F36 (no timers decide a send), W1, R2 to R6.
- Screens:
  - The redraw `lead-handoff/stuck-send-redraw-1128/`, r1 to r8, is not approved; it is with the laptop lead.
  - The cover-the-fee canvas `pay-it-yourself-canvas/` sections 1 and 1c are the "harder states" the owner OK'd on 11-28 (he said to build them).
  - The plan lists every word per screen, and the tests pin those words.
  - Screen steps (R-rules of 11-26): the UI contract (/gsd-ui-phase) is written from these canvas files before any plan text, and the UI review follows the build.

## Depends on (R6: one flow)

- **The accounts lane's release** carries the fix of the released send code against points (i) to (v): failed → sent again, checked at the time of sending, once at a time, refused when cancelled or replaced, and the meaning of "failed". This plan builds on that release and does not redo it. Where their fix already decides a point, the plan quotes their test and adds none.
- **One-door lane:** its decision form takes a "copy of decision X" prefill (r7). This plan asks for it as a hand-over, with one test on our side, and adds no second form.
- **Drawing lane (ctx_ab8f1c238baf):** it has a "Stop this payment" question file. r8 must match whatever the owner picks there. Until then r8 is built from approved 17b's step only.

## The units (one branch per repo per unit from the accounts release; U3 and U4 also touch group_treasury's fund page)

**U1. "May still be on its way" (r3), with no hold.**
- When the fee account answers "can't tell", a wallet is told it may send but no report comes, or a request dies after asking, the site keeps only a *note*: who, which way, and the number. The note is for the page's wording. It never blocks a send.
- Any later send, report or settle clears the note.
- "Send it again" is the ordinary send, under (i) and (ii).
- Today's unknown-outcome hold (ReceiptStatusUpdater's HELD collection, in alpha12) becomes such a note for a group fund's payment. safe_governance's own SendHolds are left alone (triage row 33; out of scope).
- **`sendOutcomeOpen()` keeps its meaning, "a send may be in flight"** (a stored unsettled hash, or a note), so its readers stay safe. What each reader does:
  - The two withdrawals (group_treasury's approver-change withdrawal, and MembershipRunner's discard) still refuse to delete a payment that has a note. A payment whose send may still land is never deleted.
  - One Door's payment state (44-03), its clearing (44-12) and small-expense expiry (44-09) read it as today. Whether 44-03, 44-09 and 44-12 are built was not checked; the plan lists each with the test it needs.
  - Only the send path stops treating it as a refusal: a note never yields a 409.

**U2. The fee account's resend limit (r4).**
- At most 3 fee-account sends of the same payment in any 60 minutes. The figures sit in `config/install`.
- The count is kept in Drupal's expiring key-value store, keyed by payment, so no schema is added.
- A send is counted *before* the fee account is asked, so a request that dies still counts.
- Sends a person covers themselves don't count.
- Past the limit, the page shows r4 and the offer.
- This is a spending limit, not a timer on whether a send went out (F36).

**U3. The offer (48-06 rebuilt without attempts).**
- "Cover the fee yourself" stands while the fee account's last answer for this payment at this number was a definite refusal: limit, run out, not answering, not set up here, or U2's tries used up. Any send at that number since then ends it.
- The answer is kept per payment and number in key-value, and is replaced by the next answer.
- The states are 1a, 1b, the two caption states, r4, and 1c for members.
- Shown only to F40 senders. Members are never asked.

**U4. The page tells the truth at each step (iii).**
- PaymentView shows r1 (failed), r2 (being sent; never "no money moved"), r3 (may still be out) and r5 (members), and screen 16 once paid.
- The fund page row and the notice use the same state name. The notice is only re-worded where it says "no money moved" while a send is out.

**U5. Spent → prefilled copy (r6, r7).**
- When the number was used by something else (today's "replaced"), SSA's payment page reads "can no longer be sent".
- r6 itself is a decision page. Who marks a decision "spent" is the one-door module's job (not checked in its code), and r7 is the one-door form, which is held out of every cut.
- So U5 here is only the SSA side, plus a hand-over to the one-door lane: "spent" means paid, or the number used by something else, and the copy prefill comes from the earlier decision. U5 waits for that lane.
- 17c's cleared state is no longer the way back.

**U6. Stop this payment for good (r8): no new form here (R6).**
- `createNonceFiller()` returns nothing while a live payment holds the number (alpha12: `$later === [] || $held !== []`). It cannot stop a live payment, and reusing it would repeat triage row 29.
- One Door already draws this step as screens 23 and 24 (not in the approved set) and plans it as 44-12's clearing (not checked whether built). The drawing lane has its own "Stop this payment" question file.
- So r8 is only the organizer's link into that one flow. It is built after the owner's answer and by whichever lane owns 44-12.

## Tests (each first red at the accounts release tip, saved under p39-hold/resend/)

- **U1:** after a dead request, an unknown answer and an unreported wallet go-ahead, a send again by a person who may send gets 200, the fee account is asked once more, and the page shows r3's words. Mutation: make the note block → red.
- **U2:**
  - The 4th fee-account send within the window gets the r4 answer with the offer, and the fee account is not asked.
  - A person's own send is still allowed.
  - The window is the expiring store's: a test clock moves past 60 minutes, then a send is allowed.
- **U3:** each refusal kind gives the offer to an approver and the payee, never to a member; any later send ends it.
- **U4:** each state's words, pinned from the canvas file. "No money moved" is never shown while a stored hash is unsettled.
- **U5:** replaced → r6 with the link; paid → never r6.
- **U6:** one test that the link reaches the one-door clearing flow for organizers only. That flow's own tests stay with its lane.
- **Walk (48-07):** on a local chain, fee service stopped, fee account empty, limit reached, a dropped send and a reverted send. Each ends paid once, with the fee account's call count recorded.

## Threat section (what the plan states, not fixes)

- **A stop is final only once it goes through.** The approvals already given work for anyone holding them while the number is unused, and covering the fee yourself hands them to an approver's browser. Until the stop runs, a stopped, cancelled or withdrawn payment could still go out once (accepted by the laptop lead, 11-28).
- **Sending again can spend one extra fee** when the first send lands after all. It never pays twice.
- **The resend limit is per payment.** Many different payments can each use their 3 tries. The fee service's own limit stays the backstop.

## Triage rows it must not repeat (23, 29 to 33), one line each

| Row | Why it cannot recur here |
|---|---|
| 23 | No own-send mark exists to stick. A note never blocks. |
| 29 | No do-nothing way out. The stop is a choice, never the way past. |
| 30 | No attempts to settle. A send at a spent number is refused because the number was read when the person sent. |
| 31 | No adoption step. Clearing a dropped hash is now the wanted path to send again. |
| 32 | A report of a hash already recorded for any payment of the fund is refused. A pending hash can't be proven to be this payment's at report time (alpha12 accepts it as "unverified"). It is proven when the receipt is read, and a send whose receipt is not this payment's, or which is dropped, ends r2 and is shown as r1 or r3. Nothing is left open by a refusal. |
| 33 | safe_governance's runners and holds are untouched. |

## Review and gate

Codex reads the plan and runs a second pass in a fresh session. Each brief carries the rating paragraph and the canvas line. The Gemini prompt is written and owed. Then the build, unit by unit. Each unit gets green suites on its ref, Codex twice on the code, and the walk. Nothing is turned on at a site until the laptop lead says so.
