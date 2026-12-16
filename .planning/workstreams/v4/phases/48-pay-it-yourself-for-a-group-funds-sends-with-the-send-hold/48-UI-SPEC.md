---
phase: "48"
slug: "pay-it-yourself-for-a-group-funds-sends-with-the-send-hold"
status: approved
reviewed_at: "2026-11-26"
shadcn_initialized: false
preset: none
created: "2026-11-26"
---

# Phase 48 — UI Design Contract

> The visual and interaction contract for phase 48's pages, written FROM the canvas, screen by screen, by the phase 48 planner (owner's order of 11-26 via the laptop lead: the contract comes from the approved canvas, before planning or building; the UI review `/gsd-ui-review` runs after the build, beside the walk's canvas leg). Checked by gsd-ui-checker.

## Sources and approval state

| Source | Path | State |
|---|---|---|
| One Door canvas, screen 15 "Approved: send it" | `~/Code/localnodes/lead-handoff/p44-canvas/index.html#s15` | **Approved** by the owner (he approved it and asked for it to be built, 2026-11-25, register D26). Marked "changed after approval" (F36: the payment waits). This phase replaces exactly that mark's box and button. |
| One Door canvas, screens 17b and 17c (clearing, cleared) | same file, `#s17b`, `#s17c` | **Approved** (D26). 17b is marked "changed after approval". Reused here for words only. |
| One Door canvas, screen 7b (the not-set-up sentence) | same file, `#s7b` | **Approved** (D26). Its sentence changes (canvas answer 3 (b)); the laptop lead names the change to the owner. |
| Canvas "Cover the fee yourself on group payments" | `~/Code/localnodes/lead-handoff/pay-it-yourself-canvas/` (`index.html`, `NOTES.md`, pictures 1280 and 390 wide) | **Not yet approved.** Drawn 11-26, answered by the laptop lead (`chief/PAY-IT-YOURSELF-CANVAS-ANSWERS-1126.md`), published by him as drawn and republished after 1a, 1b and 3b were redrawn. **The owner's look is still awaited.** It gates every page task of this phase (48-05 Task 3, 48-06 Task 3). |

Word markers in this contract:
- **fixed** means from a ruling or an approved screen; the source is given.
- **draft** means the canvas worker's words, published by the laptop lead as drawn but not ruled. A draft word stays marked draft here. It is built as drawn, and it changes if the owner's look changes it.

**No page in this phase has an owner-approved screen except screen 15's unchanged parts.** The drawing exists for every page. The build of each page waits for the owner's look (D-09 and the checkpoints). Nothing in this contract holds up the phase's work that changes no page: 48-01 to 48-04, and the server parts of 48-05 and 48-06.

---

## Design System

| Property | Value |
|----------|-------|
| Tool | none (Drupal; Open Social theme as built on the site) |
| Preset | not applicable |
| Component library | none (Drupal render arrays, Form API, `<details>`) |
| Icon library | the theme's own SVG icons; one warning icon in the alert box (as drawn) |
| Font | Montserrat 400 and 600 (the site's font; files in the canvas's `fonts/`) |

There is no component inventory: `Tool: none`, so this section is omitted by design. The pages reuse the existing payment page (`safe_smart_accounts` `PaymentView`), the group fund page (`group_treasury`) and one Drupal confirm form.

**Page frame (canvas answer 8 (a)).** Every page below sits in the group frame:
- the site bar, the group header, the left column with the group card, the group tabs with "Fund" active, and the footer;
- "Back to the group fund" at the bottom of the payment-page frames.

The built payment page does not have this frame today; it has the module's own layout. The frame move is its own small unit, ahead of this phase's page work. It is being done by the fee-offer lane, with proof beside screen 15 in `~/Code/localnodes/lead-handoff/payment-page-frame/` (chief handover 1126a, 02:26). Todo: `.planning/todos/pending/2026-11-26-payment-pages-in-the-group-frame.md`. This phase's pages are built on top of that frame and add nothing to it.

---

## Spacing Scale

New elements in this phase use only these values (multiples of 4):

| Token | Value | Usage |
|-------|-------|-------|
| xs | 4px | gap between the alert's two lines |
| sm | 8px | gap between buttons in one action row; gap between the icon and the text in the alert |
| md | 16px | the alert's and the panel's inner padding; the space above and below an action row |
| lg | 24px | the space above "How this works" and above "Back to the group fund" |
| xl | 32px | the gap between the left column and the main column (the theme's own) |

Exceptions: the alert box, the panel, the action row, "How this works" and the back link are the theme's existing components, and they keep the paddings and gaps the canvas draws (alert 14/18px padding, 12px icon gap, 18px margin; action-row gap 10px; panel 16/20px; 20px and 22px top margins). The tokens above apply only to anything this phase adds that the theme does not already style. At the walk, the canvas's drawn values are what is compared, and a difference is fixed or named. The theme's existing paddings around the header, tabs and footer stay as built. The canvas draws them with the theme's own numbers, and this phase does not touch them.

---

## Typography

| Role | Size | Weight | Line Height |
|------|------|--------|-------------|
| Note (the ETH line under the clearing's buttons, captions) | 14px | 400 | 1.5 |
| Body (sentences, the alert, the panel, buttons, links, "How this works") | 16px | 400; the alert's first sentence 600 | 1.55 |
| Amount on the clearing ("Pays nothing") | 22px | 600 | 1.3 |
| Page title and payment amount (the theme's h2 and the amount, as screen 15) | 30px | 600 | 1.25 |

Four sizes and two weights for this phase's own new text. Elements the theme already styles keep the theme's style exactly as the canvas draws it, and are not re-specified here: buttons (`.btn`, 15px), the "How this works" disclosure (15px, its summary 500), the "Practice mode" line (15px) and the h2. The canvas is the acceptance test: where it draws a theme style, the theme style wins over this table. The theme's h2 is drawn at 500. If the built theme renders it at 500, that is the theme's existing style, not a new weight; the walk compares it with screen 15.

---

## Color

| Role | Value | Usage |
|------|-------|-------|
| Dominant (60%) | #f4f4f4 page, #ffffff surfaces | page background, the main column |
| Secondary (30%) | #134e4a | footer, the left column's "Joined" outline, badges |
| Accent (10%) | #0f766e | the ONE primary button on each page; nothing else |
| Warning (semantic) | #fffbea fill, #b58a00 border (4px left) | the alert box of screens 1a, 1b and 2, and the "Practice mode" line (existing) |
| Panel (neutral) | #f5f9fa fill, #d9d9d9 border | screen 1c's waiting panel; screen 3's "nothing is paid twice" panel |
| Destructive | not used | no red anywhere: clearing is confirmed on its own page (screen 3) instead |
| Link | #115e59 | "The earlier send didn't go out", "How this works", "Back to the group fund", "Cancel" |

Accent reserved for these elements only:
- "Cover the fee yourself" on 1a and 1b;
- "Clear this payment" on screen 3;
- "Send the clearing" on 3b.

On screen 2, "Send the payment" is drawn in the primary style but greyed (off).

---

## Screen by screen

The money examples ("Northside Repairs", "$240.00", "Fix the porch steps", "Avery, Maya · 2 of 3 · enough") are the canvas's sample data. Real pages show the payment's own data.

### Screen 15: a ready group payment (approved, the base)

The base layout, unchanged in every state, top to bottom:
1. Title "Payment to Northside Repairs" (fixed, 15).
2. "**Practice mode:** no real money moves here." (fixed: the built page's line; practice sites only).
3. The amount.
4. "Carries out" with the decision link, and "Approved" with "Avery, Maya · 2 of 3 · enough" (fixed, 15).
5. The state block (below).
6. "Back to the group fund" (fixed: the built page).

| State | Who | State block |
|---|---|---|
| Ready | whoever may send (F40) | "Send the payment" (fixed, 15). Status "can't tell" shows this same button: Send asks the fee account (F42). |

The approved state block "The community's fee account can't cover the cost of sending right now. It can be sent once the fee account can cover it." + "Try again later" (F36's mark) **goes away**. It is replaced by 1a, 1b, 1c and 2 below (canvas answer 4 (a)).

### Screen 1a / 1b: the fee account refused this send (changes 15; drawn, owner's look awaited)

Shown to: the fund's approvers and the person being paid (F40, F45). Pictures: `1a-not-answering-{desktop,phone}.png`, `1b-run-out-{desktop,phone}.png`.

Focal point: the alert box, then the one primary button.

State block, in order:
1. Warning alert with icon:
   - line 1, weight 600, the cause:
     - unreachable: "The community's fee account isn't answering right now. You can cover the fee yourself and send it." (fixed, F44)
     - cannot_pay: "The community's fee account has run out for now. You can cover the fee yourself and send it." (fixed, F44)
     - limit (caption only, canvas answer 9): "The community's fee account has reached its limit for now, so it can't cover the cost of sending this until 3:00 pm. You can cover the fee yourself and send it." The first sentence is **draft** ("sending this" replaces 7b's "carrying this out"; the time is the fee account's). The second is fixed (F44).
     - network (caption only): "The community's fee account doesn't cover payments on this site yet. You can cover the fee yourself and send it." (fixed, canvas answer 3 (b); also replaces approved 7b's sentence)
   - line 2: "You need a little ETH in your own wallet to cover the fee." (fixed, canvas answer 1; "ETH" is the network's own coin symbol from its setting, the same word on a test network; no "coin" or "network" in the sentence)
2. One primary button: "Cover the fee yourself" (fixed: 7b note A9, F39). No second button (canvas answer 4 (a)).
3. "How this works", closed at first (drawn open only so it can be read): "Sending a payment has a small fee. The community's fee account normally covers it. When it can't, the people who may send this payment (the fund's approvers and the person being paid) can cover the fee from their own wallet. The $240.00 still comes from the group fund, and only with the approvals already given. On this practice site the fee is paid in practice coin of the test network, with no value. Ordinary members are never asked to pay." (**draft**)

Interaction:
- Pressing "Cover the fee yourself" opens the person's wallet (the existing own-wallet path: pre-check, wallet, report).
- If the wallet refuses, the page returns to this state and the number is free again (F51).
- The offer stands while the last closed attempt is this refusal and nothing has been taken since (48-06). After another send attempt it reverts to the state that attempt gives.

### Screen 1c: an ordinary member, same moment (changes 15; drawn, owner's look awaited)

Shown to: anyone who may view the payment but may not send it (the person being paid and the approvers never see this). Picture: `1c-member-{desktop,phone}.png`.

Focal point: the panel.

State block: a neutral panel with two lines:
- "**Approved. Waiting to be sent.**" (fixed, canvas answer 2 (a))
- "The fund's approvers and the person being paid can send this payment." (fixed, F40)

No cause, no button, no "How this works" (canvas answer 2 (a)). A member is never asked to pay (F1).

### Screen 2: an earlier send is being settled (changes 15; drawn, owner's look awaited)

Shown to: everyone who may view the payment. The link is for organizers only (F37 Q2). Picture: `2-earlier-send-{desktop,phone}.png`.

Focal point: the alert box.

State block, in order:
1. Warning alert with icon, weight 600: "A send of this payment was started and hasn't settled yet. It can't be sent again until it settles, and later payments from the fund wait." (**draft**)
2. "Send the payment", shown greyed and inactive (words fixed, 15).
3. Under it, depending on the viewer:
   - organizers: the link "The earlier send didn't go out" (fixed, F37 Q2 (a)); it opens screen 3;
   - everyone else: the line "If the earlier send didn't go out, an organizer can clear this payment." (fixed, canvas answer 6 (a)).
4. "How this works", closed at first: "When a payment is sent, the public record settles it within minutes: it either went out or it didn't. Until then nothing else is sent from the fund, so the same payment can never go out twice. If a send never settles, for example because the community's fee account stopped answering in the middle of it, an organizer can say the earlier send didn't go out." (**draft**)

On the group fund page, organizers see "A send is waiting to settle" (**draft**, 39-08's working text) with the same link "The earlier send didn't go out" (fixed), also when the payment itself was deleted (39-08 M11); others see no link there.

A held "maybe sent" answer always shows this state, never 1a or 1b (48-06 `testOutcomeUnknownNeverOffers`).

### Screen 3: the organizer's confirm page (NEW: no approved screen; drawn, owner's look awaited)

Shown to: the fund's organizers, and a personal account's owner (F37 Q2). Picture: `3-way-out-{desktop,phone}.png`. It is a Drupal confirm form (GET, then POST with its token), keyed by the attempt.

Focal point: the "Clear this payment" button.

Content, in order:
1. Title: "The earlier send didn't go out". The words are fixed (F37 Q2); using them as the title is **draft**.
2. "Payment to Northside Repairs · $240.00 · carries out Fix the porch steps" (**draft** layout of known facts; the decision is a link).
3. "A send of this payment was started and hasn't settled. If it didn't go out, clear this payment so the fund can go on." (**draft**)
4. "Clearing pays nothing. The approvers sign it once more, and once it goes through, this payment and its approvals can no longer be used. To pay Northside Repairs after that, propose the decision again." (**draft**, built from approved 17b and 17c)
5. Neutral panel: "If the earlier send did go out after all, nothing is paid twice; one fee may be spent." (fixed, F37 Q2 (a))
6. Actions:
   - primary button "Clear this payment" (fixed: 17b and 21a; here by canvas answer 5 (a));
   - the link "Cancel" (**draft**: drawn on the canvas as Drupal's own confirm-form link; no ruling or approved screen names it, so the owner's look may replace it, for example with "Keep the payment as it is"; it returns to the payment page).
7. "How this works", closed at first: "The earlier send may still be on its way. Clearing puts a payment that pays nothing in the same place in the fund's queue, and only one of the two can ever go through. If the earlier send arrives first, Northside Repairs is paid once and the clearing is not used (its fee may be spent). If the clearing goes through first, the earlier send can never be used." (**draft**)

Other states of this page (caption only, no picture: canvas answer 10):
- Nothing was ever sent: "Nothing was sent for this payment. It can be sent again." and the button "Let it be sent again" (**draft**). It releases the payment directly, with no clearing.
- Already settled by the public record: "This payment already went out." (**draft**), and no button.

### Screen 3b: the clearing's own page (NEW: no approved screen, pattern of 17b and 21a; drawn, owner's look awaited)

Picture: `3b-clearing-{desktop,phone}.png`. Shown to the fund's approvers. Members see the caption line below. The original payment's payee is never offered a send here (canvas answer 7 (a)).

Focal point: "Send the clearing".

Content, in order:
1. Title: "Clearing the payment to Northside Repairs" (**draft**).
2. The "Practice mode" line (fixed, the built page).
3. Amount line "Pays nothing" (**draft**).
4. "Takes the place of": "Payment to Northside Repairs ($240.00), whose earlier send didn't go out" (**draft**; the payment is a link). Then "Approved", with the signers.
5. "Once this goes through, the payment to Northside Repairs and its approvals can no longer be used." (**draft**, adapted from approved 17b)
6. Actions:
   - primary button "Send the clearing" (**draft**: the community send);
   - secondary button "Cover the fee yourself" (fixed; always offered here: F52, laptop lead Q11).
7. Note, 14px: "You need a little ETH in your own wallet to cover the fee." (fixed, canvas answer 1)
8. "How this works", closed at first:
   - the first two sentences are fixed (approved 17b): "Clearing is a do-nothing payment in the same place in the fund's queue. Once it goes through, the old approvals can never be used."
   - the rest is **draft**: "The community's fee account covers its small cost when it can. Because the earlier send is what failed here, whoever may send the clearing can also cover the fee themselves straight away. Members are never asked to pay."
9. "Back to the group fund" (fixed).

Other states (captions):
- Before enough signatures: "Clearing this payment: Avery has signed. Needs 2 of 3 approvers." and the button "Approve the clearing" (fixed, approved 17b).
- Members: "This payment is being cleared because its earlier send didn't go out. The approvers can send the clearing." (**draft**), and no buttons.
- After the clearing, on the original payment: "Agreed, not paid (cleared)" and "Propose it again" (fixed, approved 17c; canvas answer 11).

---

## Copywriting Contract

| Element | Copy |
|---------|------|
| Primary CTA (1a, 1b) | "Cover the fee yourself" (fixed) |
| Primary CTA (3) | "Clear this payment" (fixed) |
| Primary CTA (3b) | "Send the clearing" (draft) |
| Secondary CTA (3b) | "Cover the fee yourself" (fixed) |
| Primary CTA (3, nothing sent) | "Let it be sent again" (draft) |
| Signing CTA (3b, before enough signatures) | "Approve the clearing" (fixed, 17b) |
| Confirm-form exit (3) | "Cancel" (draft: Drupal's confirm-form link, returns to the payment; the canvas and the approved pattern use it) |
| Empty state | Not applicable: no list or collection is added. The member's "nothing to do" state is 1c's "Approved. Waiting to be sent." with who can send it. |
| Error state: the fee account refused | The cause sentence + "You can cover the fee yourself and send it." + the ETH line (1a, 1b, limit, network above): the problem and the way forward in one box |
| Error state: the wallet refused | Back to 1a or 1b with the number free (F51); the person can try again or someone else who may send can |
| Error state: the send is held | Screen 2's sentence; the way forward is the organizer's link, or the line saying an organizer can clear it |
| Destructive confirmation | Clearing: its own confirm page (screen 3), with "If the earlier send did go out after all, nothing is paid twice; one fee may be spent." and "Clear this payment" / "Cancel" |

All words avoid the technical vocabulary that W1 and memory "plain words for visitors" forbid (no "nonce", "Safe", "transaction", "gas", "chain", "network" in visitor text). The one technical fact, the coin, is named by its symbol as the laptop lead ruled.

---

## UI Considerations

Applicable state considerations resolved: 9 covered, 2 backstop, 0 unresolved

| Category | Element(s) | Status | Resolution / Reason |
|----------|------------|--------|---------------------|
| error | payment page, fee account refused (4 kinds) | ✅ covered | Each of unreachable, cannot_pay, limit and network renders its exact cause sentence + the ETH line + one "Cover the fee yourself" button for F40's people only |
| error | payment page, held "maybe sent" | ✅ covered | A held send renders screen 2's sentence and never the offer |
| partial | screen 2 by viewer | ✅ covered | Organizers see the link "The earlier send didn't go out"; everyone else sees "If the earlier send didn't go out, an organizer can clear this payment." |
| zero-one-many | who sees the offer | ✅ covered | The approvers and the person being paid see 1a and 1b; an ordinary member sees 1c; a site administrator outside the group sees no payment data (D-05) |
| zero-one-many | the clearing (3b) | ✅ covered | Only approvers see "Send the clearing" and "Cover the fee yourself"; the original payee and members see no send control |
| partial | 3b before enough signatures | ✅ covered | Renders 17b's "Clearing this payment: Avery has signed. Needs 2 of 3 approvers." and "Approve the clearing" |
| empty | screen 3 when nothing was ever sent | ✅ covered | Renders "Nothing was sent for this payment. It can be sent again." and "Let it be sent again" |
| populated | screen 3 when already settled | ✅ covered | Renders "This payment already went out." and no button |
| loading | after a send or refusal, page reload | ✅ covered | The page is read from the attempt record at render time, with the attempt cache tag; a reload after a refusal shows the offer (48-06 `testRefusalThenReloadShowsTheOfferWithCachingOn`) |
| long-text | cause sentence + ETH line on phone (390 wide) | 🧪 backstop | The alert wraps without horizontal scroll; the button stays full words; checked at the walk against `1a`/`1b` phone pictures |
| long-text | 3b's two buttons on phone | 🧪 backstop | "Send the clearing" and "Cover the fee yourself" wrap to two rows on phone, as drawn in `3b-clearing-phone.png`; checked at the walk |

---

## Registry Safety

| Registry | Blocks Used | Safety Gate |
|----------|-------------|-------------|
| none | none (Drupal; no shadcn, no third-party UI registry) | not applicable |

---

## Acceptance (how the build is compared)

- At the walk (48-07), each built page is screenshotted, desktop 1280 and phone 390, in the same state as its canvas picture. It is put beside:
  - `a15` for ready;
  - `1a`, `1b` and `1c`;
  - `2`, `3` and `3b`.
- Every difference in layout, words and controls is fixed, or listed as a NAMED CHANGE with its reason. A BROKEN LOOK blocks the hand-over.
- After the build, `/gsd-ui-review 48` runs beside that canvas leg.
- If the owner's look changes a picture or a draft word, this contract is updated first, and the plans follow it.

## Plans corrected to this contract (2026-11-26)

- **48-05 Task 3.** The checkpoint named canvas items 2 and 3 only. It now also names 3b (the clearing's page), the canvas pictures, this contract, and the frame unit as a precondition.
- **48-06 Task 3.** Plain markup until the canvas is approved stays. It now names this contract and the frame unit. The limit sentence follows the canvas ("…can't cover the cost of sending this until @time.", draft) in place of keeping `LIMIT_REACHED`'s "can't cover this payment until @time" (SponsorCoverage.php:118 @fffd88c).
- **48-07.** The walk compares with the canvas pictures by name and with this contract. `/gsd-ui-review 48` is added after the build.
- **48-CONTEXT D-09.** It names this contract, screens 1c and 3b, and the canvas's approval state.

## Checker Sign-Off

gsd-ui-checker, 2026-11-26, on a7b66fb5: "Status: APPROVED (no BLOCKs; four FLAGs below)", "## UI-SPEC VERIFIED".

- [x] Dimension 1 Copywriting: FLAG ("Cancel" marked fixed without a ruling) → now marked draft
- [x] Dimension 2 Visuals: PASS
- [x] Dimension 3 Color: PASS
- [x] Dimension 4 Typography: FLAG (theme styles at 15px and 500 not named) → named as the theme's, drawn values win
- [x] Dimension 5 Spacing: FLAG (canvas paddings differ from the tokens) → the theme's drawn values named, tokens only for new styling
- [x] Dimension 6 Registry Safety: PASS
- [x] Dimension 7 Inventory Provenance: PASS
- Also fixed: the fund-page line's audience, link and deleted-payment case (screen 2), as the canvas aside says.

The four fixes were made after the check. gsd-ui-checker re-checked them on 9e4c7f5e, 2026-11-26, reading only: "Re-check: 4 of 4 flags resolved; Status: APPROVED", "## UI-SPEC VERIFIED"; all 7 dimensions PASS.

**Approval:** approved 2026-11-26 as a contract. The canvas itself still awaits the owner's look, which gates every page task.
