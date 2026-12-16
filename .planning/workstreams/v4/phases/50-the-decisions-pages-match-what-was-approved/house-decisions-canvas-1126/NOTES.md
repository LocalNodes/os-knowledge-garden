# House decisions, redrawn as they stand on 11-26: notes for the canvas

Drawing only; nothing here is built or published. The laptop lead publishes. Open `index.html`, which shows every picture with its caption. Each screen is also drawn live at `index.html?shot=<id>&frame=<desktop|phone>`. Add `&marks=0` to see the page as a visitor reads it, with no marks and nothing struck. The pictures in this folder are taken with the marks on, from that live drawing.

**What this is.** It is the house canvas the owner approved on 11-12 (`.planning/workstreams/v4/phases/25.3-group-templates/25.3-CANVAS.html` on hub main, register D13). It shows every decision screen that still stands, with three kinds of change applied:
- (a) the reconciliation rows of 11-24 (`25.3-CONTEXT.md`, R-01 to R-12): a group, not a house; who may read; the stream, fund and leaver screens taken out;
- (b) the 11-26 words: "the people who decide", "Propose a decision", no "round", no "roster", no "recorded". The list-page strings the laptop lead ruled are in plan 47-02 task 6, and they are used here word for word;
- (c) the group's own frame on every group page: the header, the left column, and the tabs with Decisions active.

Every change from the 11-12 version is marked on the picture with what made it. The words are in the table below, which is generated from the same data the drawing uses. The same data, as the words tests pin, is `../50-CANVAS-WORDS.json`, regenerated with `../tools/canvas-words.cjs`.

**How it was made.** The same way as the approved "Decisions in every group" canvas (11-26), whose page frame, colours, Montserrat files (in `fonts/`), group header, left column, tabs and footer are reused. Nothing is fetched from elsewhere. Each 11-12 screen's words were taken by rendering it with the review notes off and its "Who can change this?" box open. A script then checked that every line of every redrawn screen is either still on the new page or listed in the table as changed, drafted or taken out.

**Second version (11-26, later):** screen 2 is redrawn to the laptop lead's working answer 4. "Money decision" is no longer a kind; the kinds are Everyday and Changing the rules; a decision that pays someone gets the money rule by itself. Screens 14 and 22 are redrawn to his answers 7 and 9. His twelve working answers are under the questions at the end. The owner may change any of them, and the drafts stay drafts until he has looked.

## Marks
- **yellow, with a tag:** changed by a ruling. The tag names it: R-n (`25.3-CONTEXT.md`), a register id (D20, D26, D32 …), "laptop lead 11-26", or "laptop lead 11-26 (47-02 t6)" for his list-page strings.
- **blue, tagged draft:** the word had to change and no ruling gives the new word. These are my drafts, listed as questions.
- **red, struck:** taken out by a ruling, or a canvas-only link (see question 11). It is drawn only with the marks on.
- **unmarked:** as approved on 11-12. Names, titles, dates and sample text are fictional content, not marked.

## What the drawing changes beyond the words
- **The frame.** The 11-12 house canvas draws no group header. It has its own top band ("Willow House · Fictional example · 12 house members") and a side list of links (House setup, Library, Stream, Decisions, Fund, House roster, House rules, Meeting record, Notices). Here every group page sits in the site's group frame, as on the approved "Decisions in every group" screens: the black top bar, the group header with "Access permissions", New post and Invite, the left column with the member count and "Joined", and the tabs with Decisions active (the laptop lead's order (c), 11-26). The side list's other pages have no place in that frame; their screens are either redrawn here or out (the table at the end).
- **Two site pages.** "Your notices" and "You can't read this record" are drawn as site pages, not group pages: the title sits in the left column, as on the approved creation form. The notices list is not inside one group, and the refused person is not in the group.
- **Choices drawn as fields.** Selects are drawn closed, with their options in a line under them ("Options: …"). That line is a drawing aid; on the page the options are inside the select.
- **The phone frame is inferred**, as on the last canvas. The left column is not shown, the top links fold away, and the tab strip is scrolled to Decisions.
- **Left out:** the floating assistant button.
- **Not redrawn:** One Door's own parts, where One Door (D26, approved 11-25) draws the same page later. These are the payment line on the Decisions list (One Door screen 1), "This decision pays someone" opened (screen 3), the box on an open decision that pays someone (screen 11) and the payment states after agreement (screens 12 to 17c). Each redrawn screen's caption says where One Door adds to it.

## Findings from the audit (`chief/CANVAS-AUDIT-1126.md`), checked against the canvas
- **The organizer is refused "Withdraw or replace" on a decision a member proposed.** The 11-12 screen says: "Only the proposer or facilitator can replace or withdraw an open round." No ruling gives the organizer that step. That is as drawn, not a fault. It is kept on screen 16 (with "decision" for "round").
- **The leave page in a general group says "this house" three times and has no title.** The leave screens are out of this canvas (R-09; the leaver work is another lane's), but R-01 makes "house" wrong on a general group. This goes to the plans as a todo, not a screen here.


## The pictures (desktop 1280 wide, phone 390 wide)

| # | Screen | Live id | 11-12 screen | Pictures |
|---|---|---|---|---|
| 1 | Decisions, with decisions in it | `register` | `#register` | `01-register-desktop.png`, `01-register-phone.png` |
| 2 | Propose a decision | `proposal` | `#proposal` | `02-proposal-desktop.png`, `02-proposal-phone.png` |
| 3 | Propose a change to the rules | `rule-change` | `#rule-change` | `03-rule-change-desktop.png`, `03-rule-change-phone.png` |
| 4 | An open decision: respond | `respond` | `#respond` | `04-respond-desktop.png`, `04-respond-phone.png` |
| 5 | Before the last person agrees | `last-response` | `#last-response` | `05-last-response-desktop.png`, `05-last-response-phone.png` |
| 6 | Blocked, still open | `live-blocked` | `#live-blocked` | `06-live-blocked-desktop.png`, `06-live-blocked-phone.png` |
| 7 | Agreed at the deadline | `agreed` | `#agreed` | `07-agreed-desktop.png`, `07-agreed-phone.png` |
| 8 | Closed with a block | `closed_blocked` | `#closed_blocked` | `08-closed_blocked-desktop.png`, `08-closed_blocked-phone.png` |
| 9 | Closed without enough responses | `closed_participation` | `#closed_participation` | `09-closed_participation-desktop.png`, `09-closed_participation-phone.png` |
| 10 | Closed without agreement | `closed_no_agree` | `#closed_no_agree` | `10-closed_no_agree-desktop.png`, `10-closed_no_agree-phone.png` |
| 11 | Withdrawn | `withdrawn` | `#withdrawn` | `11-withdrawn-desktop.png`, `11-withdrawn-phone.png` |
| 12 | Replaced | `replaced` | `#replaced` | `12-replaced-desktop.png`, `12-replaced-phone.png` |
| 13 | Ended, result on its way | `ended_pending` | `#ended_pending` | `13-ended_pending-desktop.png`, `13-ended_pending-phone.png` |
| 14 | Agreed early: everyone agreed | `early-agreed` | `#early-agreed` | `14-early-agreed-desktop.png`, `14-early-agreed-phone.png` |
| 15 | Agreed: the group’s rules changed | `rules-changed` | `#rules-changed` | `15-rules-changed-desktop.png`, `15-rules-changed-phone.png` |
| 16 | Replace or withdraw | `replace` | `#replace` | `16-replace-desktop.png`, `16-replace-phone.png` |
| 17 | Original text and history | `history` | `#history` | `17-history-desktop.png`, `17-history-phone.png` |
| 18 | Record a meeting decision | `meeting` | `#meeting` | `18-meeting-desktop.png`, `18-meeting-phone.png` |
| 19 | Your notices | `notices` | `#notices` | `19-notices-desktop.png`, `19-notices-phone.png` |
| 20 | The people who decide | `people` | `#roster` | `20-people-desktop.png`, `20-people-phone.png` |
| 21 | History of the people who decide | `people-history` | `#roster-audit` | `21-people-history-desktop.png`, `21-people-history-phone.png` |
| 22 | The group’s rules | `rules-current` | `#rules-current` | `22-rules-current-desktop.png`, `22-rules-current-phone.png` |
| 23 | How the deadline works | `deadline-examples` | `#deadline-examples` | `23-deadline-examples-desktop.png`, `23-deadline-examples-phone.png` |
| 24 | You can’t read this record | `denied` | `#denied` | `24-denied-desktop.png`, `24-denied-phone.png` |
| 25 | Your response wasn’t saved | `error` | `#error` | `25-error-desktop.png`, `25-error-phone.png` |
| 26 | Loading the decision | `loading` | `#loading` | `26-loading-desktop.png`, `26-loading-phone.png` |

## Every word a visitor reads, per screen

Counts across the 26 screens (each place a word is drawn counts once): approved 11-12 197, changed 43, draft 74, removed 14.

**approved 11-12** = unchanged. **changed** = a ruling changed it (the ruling, then the 11-12 words). **draft** = mine, for a yes (why, then the 11-12 words). **removed** = taken out (why).

### 1. Decisions, with decisions in it (11-12 `#register`)

- "Decisions": approved 11-12
- "Read what the group decided, with its original text and history.": **draft** (R-01 (group, not house); no "recorded" (laptop lead 11-26)); was "Read what the house recorded, with its original text and history."
- "Propose a decision": **changed**, D32, One Door screen 1 (D26), laptop lead 11-26; was "Open a round"
- "Record a meeting": approved 11-12
- ~~"House stream"~~: **removed**, R-07
- "Deadline examples": approved 11-12
- "Open": approved 11-12
- "9 of 12 people have responded.": approved 11-12
- "Blocked · still open": approved 11-12
- "An active block prevents agreement. Responses can still change before closing.": approved 11-12
- "Ended · result being worked out": **draft** (no "recorded" (laptop lead 11-26)); was "Ended · result being recorded"
- "Agreed": approved 11-12
- "7 agree · 2 stand aside · 0 blocks · 3 no response · 9 responded; 8 needed": approved 11-12
- "Closed with a block": approved 11-12
- "7 agree · 0 stand aside · 1 block · 4 no response": approved 11-12
- "Closed without enough responses": approved 11-12
- "6 agree · 0 stand aside · 0 blocks · 6 no response · 6 responded; 8 needed": approved 11-12
- "Closed without agreement": approved 11-12
- "0 agree · 8 stand aside · 0 blocks · 4 no response": approved 11-12
- "Withdrawn": approved 11-12
- "5 agree · 1 stand aside · 1 block": approved 11-12
- "Replaced": approved 11-12
- "10 agree · 1 stand aside · 1 block": approved 11-12
- "Meeting report": approved 11-12
- ~~"This records a decision. It does not authorize or send a payment."~~: **removed**, D20, One Door screen 1 (D26)

### 2. Propose a decision (11-12 `#proposal`)

- "Propose a decision": **changed**, laptop lead 11-26, One Door screen 2 (D26); was "Open a decision round"
- "Describe the decision in your own words. Proposing it keeps this text, its rules and the current list of the people who decide together.": **draft** (47-02 t7 draft wording (laptop lead 11-26: no "round", no "roster")); was "Describe the decision in your own words. Opening a round keeps this text, its rules and the current roster together."
- "What should the group decide?": **changed**, One Door screen 2 (D26); R-01; was "What are you proposing?"
- "Details": approved 11-12
- "Kind of decision": approved 11-12
- "Everyday decision": approved 11-12
- "Options: Everyday decision · Changing the rules": **changed**, laptop lead 11-26, working answer 4; One Door A6 (D26); was "Options: Everyday decision · Money decision · Changing the rules"
- "This decision pays someone": **changed**, One Door screen 2 (D26), D20; was "(not on the 11-12 screen)"
- "Open this to name who gets paid and how much.": **changed**, One Door screen 2 (D26); was "(not on the 11-12 screen)"
- "Facilitator": approved 11-12
- "Who can read this?": approved 11-12
- "This group only": **changed**, R-03, R-12; was "This house only"
- ~~"Options: This house only · Whole community"~~: **removed**, R-03
- "Options: Public · Whole community · This group only (only what the group allows)": **changed**, R-03, R-12; was "Options: This house only · Whole community"
- "This-group-only items can be read by every member of the group. Whole-community items can be read by every signed-in member of the site. Public items can be read by anyone. Only the people who decide on it can respond.": **draft** (R-03 gives the three choices; the sentence is mine); was "House-only items can be read by every house member. Whole-community items can be read by every signed-in community member. Only the decision’s roster can respond."
- "The group’s rule": **changed**, R-01; was "House rule"
- "Rule for everyday decisions: at least 8 of the 12 people who decide must respond within 7 days. Someone must agree, and there must be no blocks. It closes early only if all 12 agree.": **draft** (R-01; "the people who decide" (laptop lead 11-26)); was "House rule for money decisions: at least 8 of the 12 people on this decision’s roster must respond within 7 days. Someone must agree, and there must be no blocks. It closes early only if all 12 agree."
- "That is two-thirds of the people who decide, rounded up when the decision opens. Its required number stays the same if the list changes later.": **draft** (laptop lead 11-26: no "roster"); was "That is two-thirds of the roster, rounded up when the decision opens. Its required number stays the same if the roster changes later."
- "Respond by: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "Read the group’s rules": **changed**, R-01; was "Read the house’s rules"
- "See who decides": **draft** ("the people who decide" (laptop lead 11-26)); was "See who can respond"
- "I confirm the text, the people who decide, the group’s rule and the closing time.": **draft** (R-01; laptop lead 11-26: no "roster"); was "I confirm the text, roster, house rule and closing time."
- "Propose decision": **changed**, One Door screen 2 (D26); was "Open round"
- ~~"This records a decision. It does not authorize or send a payment."~~: **removed**, D20, One Door screen 2 (D26)

### 3. Propose a change to the rules (11-12 `#rule-change`)

- "Change our group’s rules": **changed**, R-01; was "Change our house’s rules"
- "Here are the rules we have now and the changes proposed. If this passes, the new rules apply to new decisions. Decisions already open keep their original rules.": approved 11-12
- "Now": approved 11-12
- "Everyday and money decisions — now: At least two-thirds of the people who decide on it must respond within 7 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early.": **draft** (laptop lead 11-26: no "roster"); was "Everyday and money decisions — now: At least two-thirds of the opening roster must respond within 7 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early."
- "Changing the rules — now: At least two-thirds of the people who decide on it must respond within 14 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early.": **draft** (laptop lead 11-26: no "roster"); was "Changing the rules — now: At least two-thirds of the opening roster must respond within 14 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early."
- "Proposed": approved 11-12
- "Everyday and money decisions — proposed: Every one of the people who decide on it must respond within 7 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early.": **draft** (47-02 t7 draft wording); was "Everyday and money decisions — proposed: Everyone on the opening roster must respond within 7 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early."
- "Changing the rules — proposed: Every one of the people who decide on it must respond within 14 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early.": **draft** (47-02 t7 draft wording); was "Changing the rules — proposed: Everyone on the opening roster must respond within 14 days. Someone must agree, and there must be no blocks. Only everyone agreeing closes it early."
- "Why change these rules?": approved 11-12
- "This change needs at least 8 of the 12 people who decide on it to respond within 14 days, with someone agreeing and no blocks. It closes early only if all 12 agree.": **draft** (laptop lead 11-26: no "roster"); was "This change needs at least 8 of the 12 people on its roster to respond within 14 days, with someone agreeing and no blocks. It closes early only if all 12 agree."
- "Respond by: Nov 25, 2026 at 6:00 PM MST": approved 11-12
- "See who decides": **draft** ("the people who decide" (laptop lead 11-26)); was "See who can respond"
- "Who can read this?": approved 11-12
- "This group only": **changed**, R-03, R-12; was "This house only"
- ~~"Options: This house only · Whole community"~~: **removed**, R-03
- "Options: Public · Whole community · This group only (only what the group allows)": **changed**, R-03, R-12; was "Options: This house only · Whole community"
- "This-group-only items can be read by every member of the group. Whole-community items can be read by every signed-in member of the site. Public items can be read by anyone. Only the people who decide on it can respond.": **draft** (R-03 gives the three choices; the sentence is mine); was "House-only items can be read by every house member. Whole-community items can be read by every signed-in community member. Only the decision’s roster can respond."
- "Propose this change": approved 11-12
- ~~"See an agreed rule-change example"~~: **removed**, canvas link, not on the page (working answer 11)
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 4. An open decision: respond (11-12 `#respond`)

- "Open · ends Nov 18 at 6:00 PM MST": approved 11-12
- ~~"Paying for it needs its own payment vote in the Fund."~~: **removed**, D20 (sample text)
- "Facilitator:": approved 11-12
- "This group only": **changed**, R-12; was "This house only"
- "Responded: 9 of 12 · Needed: 8 · Agreed: 7 · Standing aside: 2 · Blocking: 0 · No response: 3": approved 11-12
- "Your response": approved 11-12
- "Agree": approved 11-12
- "I support this proposal.": approved 11-12
- "Stand aside": approved 11-12
- "I can let it go ahead, without supporting it.": approved 11-12
- "Block": approved 11-12
- "This stops agreement while my block is active. I need to say why.": approved 11-12
- "Explain your response or suggest an alternative": approved 11-12
- "Optional": approved 11-12
- "A block needs a reason, so the group knows what to work on. If the proposal goes against a group agreement, name it. A stand-aside counts as taking part, not agreement. No response is not consent.": **changed**, R-01; was "A block needs a reason, so the house knows what to work on. If the proposal goes against a house agreement, name it. A stand-aside counts as taking part, not agreement. No response is not consent."
- "Record my response": approved 11-12
- "Change my response": approved 11-12
- "Responses can change while the decision is open. It closes early only if everyone who decides on it agrees. Otherwise, it stays open until the deadline.": **draft** (47-02 t7 draft wording); was "Responses can change while the decision is open. Only everyone on its opening roster agreeing closes it early. Otherwise, it stays open until the deadline."
- "Discussion": approved 11-12
- "Add to the discussion": approved 11-12
- "Post comment": approved 11-12
- "Replace or withdraw": approved 11-12
- "View history": approved 11-12
- ~~"Example: before the last person agrees"~~: **removed**, canvas link, not on the page (working answer 11)
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 5. Before the last person agrees (11-12 `#last-response`)

- ~~"Before the last person agrees"~~: **removed**, the 11-12 heading named the example; the page shows the decision’s title (working answer 7)
- "11 of the 12 people who decide on it have agreed. You have not responded yet.": **draft** (laptop lead 11-26: no "roster"); was "11 of the 12 people on the opening roster have agreed. You have not responded yet."
- "Your response": approved 11-12
- "Agree": approved 11-12
- "Stand aside": approved 11-12
- "Block": approved 11-12
- "Everyone else who decides on it has agreed. If you agree, it will close and everyone’s responses will be final.": **draft** (47-02 t7 draft wording); was "Everyone else on this decision’s roster has agreed. If you agree, it will close and everyone’s responses will be final."
- "Explain your response or suggest an alternative": approved 11-12
- "Record my response": approved 11-12
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 6. Blocked, still open (11-12 `#live-blocked`)

- "Blocked · still open": approved 11-12
- "One active block prevents agreement. The decision stays open until Nov 18 at 6:00 PM MST.": **draft** (no "round" (laptop lead 11-26)); was "One active block prevents agreement. The round stays open until Nov 18 at 6:00 PM MST."
- "10 agree · 0 stand aside · 1 block · 1 awaiting response": approved 11-12
- "Work on a replacement": approved 11-12
- "Respond or change response": approved 11-12
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 7. Agreed at the deadline (11-12 `#agreed`)

- "Agreed": approved 11-12
- "At the deadline, 9 people had responded: someone agreed and no block remained. Three people did not respond.": approved 11-12
- "Responded: 9 of 12 · Needed: 8 · Agreed: 7 · Standing aside: 2 · Blocking: 0 · No response: 3": approved 11-12
- "Closed: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "Original deadline: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "people who decide on it: 12": **draft** (47-02 t7 draft wording (laptop lead 11-26: no "roster")); was "opening roster: 12 people"
- "This records a decision. It does not authorize or send a payment.": approved 11-12
- ~~"A payment for this decision needs separate approval in the Fund."~~: **removed**, D20
- "View original text and history": approved 11-12
- "Propose a linked decision": **draft** (no "round" (laptop lead 11-26)); was "Start a linked round"
- ~~"See the linked payment in the Fund"~~: **removed**, D20
- "Back to Decisions": **changed**, early-agreed screen (approved 11-12) words it so; was "Back to register"

### 8. Closed with a block (11-12 `#closed_blocked`)

- "Closed with a block": approved 11-12
- "Not agreed. A block remained, although enough people responded.": approved 11-12
- "Responded: 8 of 12 · Needed: 8 · Agreed: 7 · Standing aside: 0 · Blocking: 1 · No response: 4": approved 11-12
- "Closed: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "Original deadline: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "people who decide on it: 12": **draft** (47-02 t7 draft wording (laptop lead 11-26: no "roster")); was "opening roster: 12 people"
- "View original text and history": approved 11-12
- "Propose a linked decision": **draft** (no "round" (laptop lead 11-26)); was "Start a linked round"
- "Back to Decisions": **changed**, early-agreed screen (approved 11-12) words it so; was "Back to register"
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 9. Closed without enough responses (11-12 `#closed_participation`)

- "Closed without enough responses": approved 11-12
- "Not agreed. Only 6 people responded; 8 were needed.": approved 11-12
- "Responded: 6 of 12 · Needed: 8 · Agreed: 6 · Standing aside: 0 · Blocking: 0 · No response: 6": approved 11-12
- "Closed: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "Original deadline: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "people who decide on it: 12": **draft** (47-02 t7 draft wording (laptop lead 11-26: no "roster")); was "opening roster: 12 people"
- "View original text and history": approved 11-12
- "Propose a linked decision": **draft** (no "round" (laptop lead 11-26)); was "Start a linked round"
- "Back to Decisions": **changed**, early-agreed screen (approved 11-12) words it so; was "Back to register"
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 10. Closed without agreement (11-12 `#closed_no_agree`)

- "Closed without agreement": approved 11-12
- "Not agreed. Enough people responded, but no one agreed. Standing aside is not agreement.": approved 11-12
- "Responded: 8 of 12 · Needed: 8 · Agreed: 0 · Standing aside: 8 · Blocking: 0 · No response: 4": approved 11-12
- "Closed: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "Original deadline: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "people who decide on it: 12": **draft** (47-02 t7 draft wording (laptop lead 11-26: no "roster")); was "opening roster: 12 people"
- "View original text and history": approved 11-12
- "Propose a linked decision": **draft** (no "round" (laptop lead 11-26)); was "Start a linked round"
- "Back to Decisions": **changed**, early-agreed screen (approved 11-12) words it so; was "Back to register"
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 11. Withdrawn (11-12 `#withdrawn`)

- "Withdrawn": approved 11-12
- "Jamie stopped deciding while the decision was open. The decision was withdrawn; Jamie’s block remains in its history.": **draft** (laptop lead 11-26: no "roster", no "round"); was "Jamie left the roster while the round was open. The round was withdrawn; Jamie’s block remains in its history."
- "5 agree · 1 stand aside · 1 block": approved 11-12
- "Closed Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "people who decide on it: 12": **draft** (47-02 t7 draft wording); was "opening roster: 12 people"
- "View original text and history": approved 11-12
- "Propose a linked decision": **draft** (no "round" (laptop lead 11-26)); was "Start a linked round"
- "Back to Decisions": **changed**, early-agreed screen (approved 11-12) words it so; was "Back to register"
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 12. Replaced (11-12 `#replaced`)

- "Replaced": approved 11-12
- "New text needs a new decision with fresh responses. The old text and block stay here.": **draft** (no "round" (laptop lead 11-26)); was "New text needs a new round with fresh responses. The old text and block stay here."
- "10 agree · 1 stand aside · 1 block": approved 11-12
- "Closed Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "people who decide on it: 12": **draft** (47-02 t7 draft wording); was "opening roster: 12 people"
- "View original text and history": approved 11-12
- "Propose a linked decision": **draft** (no "round" (laptop lead 11-26)); was "Start a linked round"
- "Back to Decisions": **changed**, early-agreed screen (approved 11-12) words it so; was "Back to register"
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 13. Ended, result on its way (11-12 `#ended_pending`)

- "Ended · result being worked out": **draft** (no "recorded" (laptop lead 11-26)); was "Ended · result being recorded"
- "The deadline has passed. Responses are closed while the result is worked out.": **draft** (no "recorded" (laptop lead 11-26)); was "The deadline has passed. Responses are closed while the result is recorded."
- "Responses closed": approved 11-12
- "This is not a final result. Check this page again shortly.": approved 11-12
- "Back to Decisions": **changed**, early-agreed screen (approved 11-12) words it so; was "Back to register"
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 14. Agreed early: everyone agreed (11-12 `#early-agreed`)

- "Agreed": **changed**, laptop lead 11-26, working answer 7; was "Agreed — everyone agreed"
- "All 12 people who decide on it agreed. The decision closed when the last Agree was saved. Its responses are final.": **draft** (47-02 t7 draft wording); was "All 12 people on the opening roster agreed. The decision closed when the last Agree was saved. Its responses are final."
- "Responded: 12 of 12 · Needed: 8 · Agreed: 12 · Standing aside: 0 · Blocking: 0 · No response: 0": approved 11-12
- "Closed: Nov 16, 2026 at 2:10 PM MST": approved 11-12
- "Original deadline: Nov 18, 2026 at 6:00 PM MST": approved 11-12
- "Back to Decisions": approved 11-12
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 15. Agreed: the group’s rules changed (11-12 `#rules-changed`)

- "Agreed — group rules changed": **changed**, R-01; was "Agreed — house rules changed"
- ~~"Fictional result example"~~: **removed**, canvas link, not on the page (working answer 11)
- "From today, everyday and money decisions need every one of the people who decide on them to respond within 7 days, and changing the rules allows 14 days with everyone responding. Each decision needs someone agreeing and no blocks, and closes early only if everyone agrees. Decisions already open keep the rules they started with.": **draft** (47-02 t7 draft wording); was "From today, everyday and money decisions need everyone on their opening roster to respond within 7 days, and changing the rules allows 14 days with everyone responding. Each decision needs someone agreeing and no blocks, and closes early only if everyone agrees. Decisions already open keep the rules they started with."
- "Responded: 9 of 12 · Needed: 8 · Agreed: 7 · Standing aside: 2 · Blocking: 0 · No response: 3": approved 11-12
- "Closed: Nov 25, 2026 at 6:00 PM MST": approved 11-12
- "Original deadline: Nov 25, 2026 at 6:00 PM MST": approved 11-12
- "Read the proposal and its original rules": approved 11-12
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 16. Replace or withdraw (11-12 `#replace`)

- "Replace or withdraw a decision": **draft** (no "round" (laptop lead 11-26)); was "Replace or withdraw a round"
- "A new text starts a new decision. The earlier text and every response stay in the history.": **draft** (no "round" (laptop lead 11-26)); was "A new text starts a new round. The earlier text and every response stay in the history."
- "New proposal text": approved 11-12
- "Reason for replacing": approved 11-12
- "Propose a linked decision": **draft** (no "round" (laptop lead 11-26)); was "Start a linked round"
- "Withdraw this decision": **draft** (no "round" (laptop lead 11-26)); was "Withdraw this round"
- "Reason": approved 11-12
- "Withdraw decision": **draft** (no "round" (laptop lead 11-26)); was "Withdraw round"
- "Only the proposer or facilitator can replace or withdraw an open decision. Nobody can remove someone else’s response or declare agreement by hand.": **draft** (no "round" (laptop lead 11-26)); was "Only the proposer or facilitator can replace or withdraw an open round. Nobody can remove someone else’s response or declare agreement by hand."
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 17. Original text and history (11-12 `#history`)

- "Original text and history": approved 11-12
- "Jordan proposed the decision with 12 people deciding. Avery was named facilitator.": **draft** (laptop lead 11-26: no "round", no "roster"); was "Jordan opened the round with 12 people on the roster. Avery was named facilitator."
- "Jamie blocked: “Keep a quiet space available on the ground floor.”": approved 11-12
- "Maya changed from stand aside to agree. The earlier response is retained.": approved 11-12
- "Jordan replaced the text with a linked new decision. The block and old text were retained.": **draft** (no "round" (laptop lead 11-26)); was "Jordan replaced the text with a linked new round. The block and old text were retained."
- "View linked decision": **draft** (no "round" (laptop lead 11-26)); was "View linked round"
- "Back to Decisions": **changed**, early-agreed screen (approved 11-12) words it so; was "Back to register"
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 18. Record a meeting decision (11-12 `#meeting`)

- "Record a meeting decision": approved 11-12
- "Save an attributed report of a decision made in a meeting. This does not create online responses.": approved 11-12
- "Decision title": approved 11-12
- "Meeting date": approved 11-12
- "Who made the decision?": approved 11-12
- "Decision method": approved 11-12
- "Source or minutes": approved 11-12
- "What was decided?": approved 11-12
- "Confirmed by": approved 11-12
- "facilitator": approved 11-12
- "Options: Avery · facilitator · Maya · recorder named by the organizer": approved 11-12
- "Who can read this?": **changed**, R-03; was "(not on the 11-12 screen)"
- "This group only": **changed**, R-03, R-12; was "(not on the 11-12 screen)"
- "I confirm this is an accurate report of the meeting record.": approved 11-12
- "Save meeting report": approved 11-12
- "Human-confirmed meeting report · no online responses collected": approved 11-12
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 19. Your notices (11-12 `#notices`)

- "Your notices": approved 11-12
- "Notices link to the record. They do not include proposal text or response counts.": approved 11-12
- "A decision was proposed": **draft** (no "round" (laptop lead 11-26)); was "A decision round has opened"
- "There is a new decision to read in Willow House.": **draft** (no "round" (laptop lead 11-26)); was "There is a new round to read in Willow House."
- "Open decision": approved 11-12
- "Someone blocked a decision": **draft** (no "recorded" (laptop lead 11-26)); was "A block was recorded"
- "A decision needs your attention in Willow House.": **draft** (no "round" (laptop lead 11-26)); was "A round needs your attention in Willow House."
- "A decision was withdrawn or replaced": **draft** (no "round" (laptop lead 11-26)); was "A round was withdrawn or replaced"
- "A decision has changed in Willow House.": **draft** (no "round" (laptop lead 11-26)); was "A round has changed in Willow House."
- "A decision has closed": **draft** (no "round" (laptop lead 11-26)); was "A decision round has closed"
- "Its result is ready to read in Willow House.": **draft** (no "recorded" (laptop lead 11-26)); was "A recorded result is ready to read in Willow House."
- ~~"Example: access has changed"~~: **removed**, canvas link, not on the page (working answer 11)
- "Notices follow your existing preferences while you belong to the group. After you leave or are removed, its notices stop, even where you can still read a page you wrote.": **changed**, R-01; was "Notices follow your existing preferences while you belong to the house. After you leave or are removed, its notices stop, even where you can still read a page you wrote."

### 20. The people who decide (11-12 `#roster`)

- "The people who decide": **changed**, laptop lead 11-26 (47-02 t6); was "House roster"
- "Twelve people decide in this group.": **draft** (laptop lead 11-26: no "roster"; R-01); was "Twelve people are approved to respond to house decisions."
- "Every member of the group can read This-group-only items, whether or not they are among the people who decide.": **changed**, laptop lead 11-26 (47-02 t6); R-12; was "Every house member can read house-only items, whether or not they are on this roster."
- "The people who decide on a decision and its required response count stay with it as proposed.": **draft** (laptop lead 11-26: no "roster", no "round"); was "The opening roster and required response count stay with each round."
- "Each decision, document and topic starts on the group’s usual reading choice. Its author can choose another the group allows. Only the people who decide on a decision can respond, whoever can read it.": **draft** (R-03 (three reading choices, the group’s default); the sentence is mine); was "Each decision, document and topic starts on This house only. Its author can choose Whole community. Only people on a decision’s saved roster can respond either way."
- "Organizer": approved 11-12
- "House member": approved 11-12
- "Change who decides": **changed**, laptop lead 11-26 (47-02 t6); was "Change the roster"
- "Member": approved 11-12
- "Action": approved 11-12
- "Stop this person deciding": **changed**, laptop lead 11-26 (47-02 t6); was "Remove from the roster"
- "Options:": approved 11-12
- "Record an eligibility dispute": approved 11-12
- "Approve a new member": approved 11-12
- "Reason": approved 11-12
- "Jamie has moved out.": **draft** (sample text; R-01); was "Jamie has left the house."
- "Removing someone while a decision they are part of is open withdraws that decision; its responses stay in the history.": **changed**, laptop lead 11-26 (47-02 t6); was "Removing someone from an open round’s roster withdraws that round. Its responses stay in the history."
- "Propose it again for the people who decide now.": **draft** (laptop lead 11-26: no "round", no "roster"); was "Start a new round for the current roster."
- "Save this change": **changed**, laptop lead 11-26 (47-02 t6); was "Record roster change"
- "Who can change this?": approved 11-12
- "A current member of the group with the organizer role can change who decides. Each change records who made it, when and why. Changing who decides does not silently lower an open decision’s saved response requirement.": **draft** (R-01; laptop lead 11-26: no "roster"); was "A current house member with the organizer role can change the roster. Each change records who made it, when and why. Changing the roster does not silently lower an open decision’s saved response requirement."
- "Leave this group": **changed**, R-01; was "Leave this house"
- "Remove a member": approved 11-12
- "Read the history of this list": **draft** (laptop lead 11-26: no "roster"); was "Read roster history"

### 21. History of the people who decide (11-12 `#roster-audit`)

- "History of the people who decide": **draft** (laptop lead 11-26: no "roster"); was "Roster history"
- "Jamie no longer decides": **changed**, laptop lead 11-26 (47-02 t6) ("no longer decides"); was "Jamie removed from the roster"
- "Changed by": approved 11-12
- "organizer": **changed**, R-01; was "house organizer"
- "Saved": **draft** (no "recorded" (laptop lead 11-26)); was "Recorded"
- "Reason": approved 11-12
- "Jamie has moved out.": **draft** (sample text; R-01); was "Jamie has left the house."
- "Before / after": approved 11-12
- "Decides / no longer decides": **draft** (laptop lead 11-26 (47-02 t6) gives "no longer decides"; the pair is mine); was "Approved / removed"
- "The open bike-storage decision was withdrawn. Jamie’s earlier block remains in its history.": **draft** (no "round" (laptop lead 11-26)); was "The open bike-storage round was withdrawn. Jamie’s earlier block remains in its history."
- "Read the withdrawn decision": **draft** (no "round" (laptop lead 11-26)); was "Read withdrawn round"
- "Back to the people who decide": **draft** (laptop lead 11-26: no "roster"); was "Back to roster"

### 22. The group’s rules (11-12 `#rules-current`)

- "Your group’s rules": **changed**, R-01; was "Your house’s rules"
- "Everyday and money decisions need at least two-thirds of the people who decide to respond within 7 days.": **draft** (47-02 t7 draft wording); was "Everyday and money decisions need at least two-thirds of the roster to respond within 7 days."
- "Changing the rules allows 14 days, with the same share.": approved 11-12
- "Someone must agree; there must be no blocks. A block needs a written reason.": approved 11-12
- "Responses can change until closing. Only everyone agreeing closes it early.": approved 11-12
- "Each decision shows how many people need to respond.": approved 11-12
- "Propose a change to the rules": **changed**, laptop lead 11-26, working answer 9; was "Propose a change"
- "See deadline examples": approved 11-12
- "New rules do not change decisions that are already open.": approved 11-12

### 23. How the deadline works (11-12 `#deadline-examples`)

- "How the deadline works": approved 11-12
- "Fictional examples · 12 people decide · at least 8 must respond.": **draft** (laptop lead 11-26: no "roster"); was "Fictional examples · 12 people on the opening roster · at least 8 must respond."
- "Latest responses": approved 11-12
- "At the deadline": approved 11-12
- "Before the deadline": approved 11-12
- "4 Agree, 4 Stand aside, 4 no response": approved 11-12
- "Agreed: 8 responded, someone agreed, no blocks.": approved 11-12
- "Stays open.": approved 11-12
- "8 Agree, 4 no response": approved 11-12
- "Agreed.": approved 11-12
- "Stays open: not all 12 agreed.": approved 11-12
- "7 Agree, 5 no response": approved 11-12
- "Not agreed: only 7 responded.": approved 11-12
- "8 Stand aside, 4 no response": approved 11-12
- "Not agreed: no one agreed.": approved 11-12
- "7 Agree, 1 Block, 4 no response": approved 11-12
- "Not agreed: a block remains, although 8 responded.": approved 11-12
- "Stays open; responses may change.": approved 11-12
- "All 12 Agree": approved 11-12
- "Already closed as agreed when the last Agree was saved.": approved 11-12
- "Closes immediately.": approved 11-12
- "Silence is no response; it is neither agreement nor an automatic stand-aside.": approved 11-12
- "A new decision with 13 people needs at least 9 responses. The earlier 8-of-12 decision keeps its saved count.": approved 11-12
- "9 responded: agreed at the deadline": approved 11-12
- "6 responded: not agreed": approved 11-12
- "This records a decision. It does not authorize or send a payment.": approved 11-12

### 24. You can’t read this record (11-12 `#denied`)

- "You can’t read this record": approved 11-12
- "This item is shared with Willow House members. Ask an organizer of the group to check your membership.": **changed**, R-01; was "This item is shared with Willow House members. Ask a house organizer to check your membership."
- "The people who decide on a decision are the ones who respond; that does not limit reading by current members of the group.": **draft** (R-01; laptop lead 11-26: no "roster"); was "A decision’s roster controls who can respond; it does not restrict reading by current house members."
- ~~"View the roster example"~~: **removed**, canvas link, not on the page (working answer 11)

### 25. Your response wasn’t saved (11-12 `#error`)

- "Your response wasn’t saved": approved 11-12
- "Something went wrong. Your saved response has not changed.": **draft** (no "recorded" (laptop lead 11-26)); was "Something went wrong. Your recorded response has not changed."
- "Try again before the closing time, or return to the decision to check its status.": **draft** (no "round" (laptop lead 11-26)); was "Try again before the closing time, or return to the round to check its status."
- "Return to the decision": **draft** (no "round" (laptop lead 11-26)); was "Return to round"

### 26. Loading the decision (11-12 `#loading`)

- "Loading the decision": approved 11-12
- "Loading the record. No result is available yet.": approved 11-12
- "Loading…": approved 11-12
- "Back to Decisions": **changed**, early-agreed screen (approved 11-12) words it so; was "Back to register"

## Drawn 11-26 for the owner, not yet approved (seven screens)

Chief 9 and the laptop lead asked for these on 11-26. Each screen is marked "not yet approved" on the canvas, and every word on it is a draft. That includes words also used on approved screens, because the screen itself is new. The word data (`50-CANVAS-WORDS.json`) holds them as `held` with `notYetApproved: true`, so no test pins them until the owner answers.

| Screen | Why it is drawn | Pictures |
|---|---|---|
| 17b `history-ends` | N5: the history entries screen 17 did not draw (someone stopped deciding, a withdrawal with its reason, each way a decision closes). Below the dashed line they are drawn together to save space; on a site each belongs to its own decision. | `17b-history-ends-{desktop,phone}.png` |
| 17c `history-empty` | N5: a decision nobody has responded to yet | `17c-history-empty-{desktop,phone}.png` |
| 20b `people-member` | gap 3 (working answer 6): a member reads the list; no change card, no organizer links | `20b-people-member-{desktop,phone}.png` |
| 20c `people-confirm-stop` | the laptop lead, 11-26: one confirm step for "Stop this person deciding" | `20c-people-confirm-stop-{desktop,phone}.png` |
| 20d `people-confirm-remove` | the laptop lead, 11-26: one confirm step for "Remove a member" | `20d-people-confirm-remove-{desktop,phone}.png` |
| 21b `people-history-more` | N5: the other kinds of change on the list's history (approved, dispute, removed from the group) | `21b-people-history-more-{desktop,phone}.png` |
| 21c `people-history-empty` | N5: the list has not changed since it was first made | `21c-people-history-empty-{desktop,phone}.png` |

The laptop lead's rulings of 11-26 on the rest:
- **"Withdraw decision" (screen 16)** stays as drawn, with no confirm step.
- **Five small states** are NAMED changes, shown with real screenshots after the build and not drawn: the empty notices list, the meeting report's own page, an open rule change, withdrawn by the proposer, and the rules block on the history page.

### The new words, per screen

### Screen 17b: Original text and history: how a decision ends (`?shot=history-ends`), not yet approved

- Original text and history
- Sam proposed the decision with 12 people deciding. Avery was named facilitator.
- Jamie blocked: “We agreed to wait for the landlord’s answer.”
- Jamie stopped deciding while the decision was open, so the decision was withdrawn. Jamie’s block stays in this history.
- Sam withdrew the decision. Reason given: “We found a volunteer, so no decision is needed.”
- The decision closed. Agreed: 9 of 12 responded and no block remained.
- The decision closed. Not agreed: only 6 of 12 responded; 8 were needed.
- The decision closed. Not agreed: a block remained.
- All 12 people who decide on it agreed, so the decision closed early.
- Back to Decisions (11-12 elsewhere: Back to register)
- This records a decision. It does not authorize or send a payment.

### Screen 17c: Original text and history: no responses yet (`?shot=history-empty`), not yet approved

- Original text and history
- Riley proposed the decision with 12 people deciding. Avery was named facilitator.
- No one has responded yet. Each response and each change will appear here.
- Back to Decisions (11-12 elsewhere: Back to register)
- This records a decision. It does not authorize or send a payment.

### Screen 20b: The people who decide, as a member reads it (`?shot=people-member`), not yet approved

- The people who decide
- Twelve people decide in this group. Every member of the group can read This-group-only items, whether or not they are among the people who decide.
- Only an organizer of the group can change who decides. Each change is kept with who made it, when and why.
- Leave this group

### Screen 20c: Confirm: stop this person deciding (`?shot=people-confirm-stop`), not yet approved

- Stop Jamie deciding?
- Jamie will no longer decide in this group. Jamie stays a member and can still read what members read.
- One open decision includes Jamie, so it will be withdrawn: “Repaint the shared hallway”. Its responses stay in its history.
- Reason
- Stop Jamie deciding
- Go back

### Screen 20d: Confirm: remove a member (`?shot=people-confirm-remove`), not yet approved

- Remove Jamie from Willow House?
- Jamie will leave the group: no longer a member, no longer one of the people who decide, and no more notices from it.
- One open decision includes Jamie, so it will be withdrawn: “Repaint the shared hallway”. Its responses stay in its history.
- Reason
- Remove Jamie
- Go back

### Screen 21b: History of the people who decide: other changes (`?shot=people-history-more`), not yet approved

- History of the people who decide (11-12 elsewhere: Roster history)
- Sam now decides
- Changed by
- organizer (11-12 elsewhere: house organizer)
- Saved (11-12 elsewhere: Recorded)
- Reason
- Before / after
- Does not decide / decides
- A dispute about whether Noor decides
- Decides / decides; the dispute is kept here
- Riley was removed from the group and no longer decides
- Decides / no longer decides (11-12 elsewhere: Approved / removed)
- Back to the people who decide (11-12 elsewhere: Back to roster)

### Screen 21c: History of the people who decide: no changes yet (`?shot=people-history-empty`), not yet approved

- History of the people who decide (11-12 elsewhere: Roster history)
- No changes yet. Avery made the first list on Oct 30, 2026; every later change will appear here with who made it, when and why.
- Back to the people who decide (11-12 elsewhere: Back to roster)


## 11-12 screens not redrawn

| 11-12 screens | Why | Ruling |
|---|---|---|
| `#setup, #setup-preview, #house-rules, #rules-advanced, #confirm` | No set-up step: Save on the creation form is the only confirm, and /group/{id}/setup redirects to Decisions. | D32; 47-03 t6 (Q14); NOTES of “Decisions in every group”, screen 1 |
| `#empty` | The empty Decisions page is drawn by “Decisions in every group”, screens 2 and 3. | D32 |
| `#stream` | Stream entries dropped; one feed item per decision belongs to the activity feed. | R-07; D19 |
| `#fund, #fund-approvers, #payment` | The fund screens are out of 25.3; paying from a decision is One Door. | R-09; D20, D26 |
| `#leave, #left, #remove, #removed, #removed-safety, #retained-page, #retained-removed, #retained-member, #safety-denied, #comment-only-denied, #community` | Leaver reading is out of 25.3 (G4 is another lane’s). | R-09 |
| `#library, #assistant-form, #assistant-question, #missing-source, #assistant-answer` | Not decision pages (the library and its assistant). | R-09 (L6); not in this canvas’s scope |
| `#document-new, #topic-new` | Not decision pages; their reading choice follows R-03. | R-03; not in this canvas’s scope |
| `#voting-design` | Says on its own face “Design example · not available in the first consensus build”. Not drawn; question 10. | (no ruling; question) |

## Questions for the laptop lead (and the owner, through him)

The laptop lead gave working answers on 11-26, for planning only. The owner may change any of them, and every draft stays marked as a draft until the owner has looked. Screens 2, 14 and 22 are redrawn to his answers 4, 7 and 9.

Each one holds back only the words or the page it names. A recommendation comes first where I have one.

1. **"Record", the verb.** The 11-26 words drop "recorded". The verb is kept as approved wherever it appears: "Record a meeting", "Record a meeting decision", "Record my response", "Record an eligibility dispute", "This records a decision. It does not authorize or send a payment.", "Each change records who made it, when and why", "Notices link to the record", "Loading the record", "You can't read this record", "an accurate report of the meeting record". Is only "recorded" out, or the verb too? **Recommend: only "recorded".**
    - **Laptop lead's working answer, 11-26, the owner may change it:** keep the verb "record" as approved.

2. **Every draft in the table above.** A yes, or his words. The ones a visitor meets most:
   - the notice headings: "A decision was proposed", "Someone blocked a decision", "A decision was withdrawn or replaced", "A decision has closed", and their lines;
   - "Ended · result being worked out" and its sentence;
   - "Propose a linked decision", "Withdraw decision", "Replace or withdraw a decision";
   - "people who decide on it: 12";
   - "Saved" (was "Recorded") and "Decides / no longer decides" on the list's history.
    - **Laptop lead's working answer, 11-26, the owner may change it:** yes to the drafts as drawn.

3. **Propose a decision: which rule text.** One Door screen 2 (D26, 11-25) has the short line "Members respond within 7 days, under the house rules." The house canvas has the fuller rule ("Rule for money decisions: at least 8 of the 12 …") with "Respond by" and a confirm tick box. Drawn: the house canvas's fuller rule, kind-neutral. **Recommend:** keep the fuller rule. The 11-12 screen was approved with it, and One Door screen 2 says "the rest of the form is the group's usual decision form".
    - **Laptop lead's working answer, 11-26, the owner may change it:** the fuller rule.

4. **"Money decision" beside "This decision pays someone".** One Door's note A6 is "One kind of decision with an optional payment, not two kinds". The house canvas has three kinds: Everyday, Money and Changing the rules. The money kind has its own rule (D3). Drawn: the three kinds kept, with One Door's closed "This decision pays someone" part under them. Does "Money decision" stay as a kind, or go, with the money rule applying to a decision that pays someone? D17's "up to" amount and One Door's A1 "one exact amount" belong to the same question (One Door's plans, not this canvas).
    - **Laptop lead's working answer, 11-26, the owner may change it:** one kind question, with the One Door reading: "Money decision" goes as a kind; a decision that pays someone gets the money rule by itself; the kinds left are Everyday and Changing the rules. Screen 2 is redrawn so.

5. **The line "This records a decision. It does not authorize or send a payment."** Under D20 a decision that names an amount and a payee IS the payment. Drawn:
   - **taken off** the Decisions list and the Propose form (One Door screens 1 and 2 draw neither with it);
   - **taken off** the result page's second sentence ("A payment for this decision needs separate approval in the Fund.") and its link to the Fund;
   - **kept** on decisions that pay nobody.

   On a decision that pays someone, One Door's payment box stands in its place. Yes?
    - **Laptop lead's working answer, 11-26, the owner may change it:** yes.

6. **"See who decides" for members.** The link on the Propose and rule-change pages leads to the list of the people who decide. Today only organizers can open that page. **Recommend:** the link shows only to someone who may open the list; a member reads the count in the rule sentence instead. The other choice is to let members read the list, which shows them names they already see on decisions (D25).
    - **Laptop lead's working answer, 11-26, the owner may change it:** members MAY read the list of the people who decide (names they already see on decisions); only organizers change it, so "See who decides" shows to members. This is an access change, planned with its own test.

7. **Example headings.** The 11-12 screens "Before the last person agrees" and "Agreed — everyone agreed" have headings that name the example, not the decision. Drawn:
   - screen 5 shows the decision's title (that heading is marked as taken out);
   - screen 14 keeps "Agreed — everyone agreed" as approved.

   **Recommend:** the decision's title on both, with the state ("Agreed") under it, as on screen 7.
    - **Laptop lead's working answer, 11-26, the owner may change it:** as recommended (screens 5 and 14 show the decision's title, the state under it).

8. **Role words on the list of the people who decide.** "Organizer" and "House member" are the house kind's own words (R-01 keeps a kind's words; phase 47 Q1 puts them on the Members page). **Recommend:** keep them on this list for a House group. A General group shows "Organizer" and "Member".
    - **Laptop lead's working answer, 11-26, the owner may change it:** as recommended.

9. **"Your group's rules" (screen 22).** No ruling takes it out, so it is drawn. On the Decisions page, though, "Decision rules" now opens a proposed rule change directly (Decisions in every group, screen 3), so this page is reached only from "Read the group's rules" on the Propose form. Keep the page, or does "Read the group's rules" open the same rule change?
    - **Laptop lead's working answer, 11-26, the owner may change it:** keep the page, read-only, with one button "Propose a change to the rules" (screen 22 redrawn so).

10. **"Two numbers for the later voting path"** (11-12 `#voting-design`) says on its face "Design example · not available in the first consensus build". It is not drawn. Yes?
    - **Laptop lead's working answer, 11-26, the owner may change it:** yes, not drawn.

11. **Links that moved the canvas, not the page.** These went to another canvas screen, with no page on a site behind them:
    - "Example: before the last person agrees";
    - "See an agreed rule-change example";
    - "Example: access has changed";
    - "View the roster example";
    - the tag "Fictional result example".

    They are marked as taken out ("canvas link, not on the page"). "Deadline examples" and "See deadline examples" are kept: they lead to a page that is drawn here (screen 23). Yes?
    - **Laptop lead's working answer, 11-26, the owner may change it:** yes.

12. **Who-can-read sentences.** R-03 gives the three choices and their labels (Public, Whole community, This group only, limited to what the group allows). The sentences under the choice, and the list page's "starts on the group's usual reading choice", are drafts.
    - **Laptop lead's working answer, 11-26, the owner may change it:** yes, as drafts.

