# Phase 50: the difference table

This table compares the built pages with the redrawn canvas, `house-decisions-canvas-1126/` (screen n = `index.html?shot=<id>`).

**Built:**
- hub main `4fccdfe70`, as read in the code;
- the audit of the published cut 156c760 (`chief/CANVAS-AUDIT-1126.md` section 1, pictures in `cut-walks/canvas-audit-1126/beside/`);
- the walk `cut-walks/1126a/canvas-reproof/`.

Every line was checked against the canvas file and the module code; the audit is a reading aid only.

**Kinds:**
- **L** layout;
- **W** a word a visitor reads;
- **C** a control (link, button, field) and what it does;
- **B** behaviour or access.

**Dispositions:**
- **CLOSE (task):** built toward the canvas by a task of this phase.
- **NEWER:** a newer approved canvas draws this page or part. Its own phase builds it, and this phase builds none of it. The cell names the phase (47, the in-flight branch "first-decision", One Door 44/44.1, 43).
- **RULING:** the canvas differs from the 11-12 version because a ruling changed it. The built page follows the ruling once closed. Each such change is on the laptop lead's named-change list (the canvas NOTES.md: 43 changed, 14 removed, each with its ruling).
- **NAMED:** a difference that stays, with its reason. It goes to the laptop lead as a NAMED CHANGE.
- **HELD:** the canvas word is a draft. It is built as drawn (working answer 2), tests do not pin it until the owner answers, and it is listed in 50-QUESTIONS.md with its screen.

The phone picture of each screen carries the same differences. There, the left column is not shown and the tab strip is scrolled to Decisions (the canvas's inferred phone frame).

## Every page: the frame

| # | Page | Canvas | Kind | Difference | Disposition |
|---|---|---|---|---|---|
| F1 | `/group/{g}/decisions`, `/new`, `/roster`, `/meeting` | every group screen | L | No group header or Decisions tab; the title sits in an empty card. | NEWER: first-decision (`GroupPageBlocksOverride`, tab and title) |
| F2 | `/decision/{id}`, `/respond`, `/change`, and new pages under `/decision/{id}/…` | screens 4 to 17, 25, 26 | L | No group header, no left column, no group tabs. The page path holds no group, so the group header blocks have no group to show. | CLOSE 50-05 t2 |
| F3 | `/decision/{id}` and the pages under it | screens 4 to 17 | L | A row of tabs (Decision / Respond / Withdraw or replace) that the canvas does not have. | CLOSE 50-05 t2 (the links on the page take their place) |
| F4 | `/decision-notices` | screen 19 | L | Site page: title in the left column. Built: matches the frame. | (no difference) |

## Screen 1: Decisions, with decisions in it (`/group/{g}/decisions`, someone who decides)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 1.1 | W | "Read what the group decided, with its original text and history." is missing. | CLOSE 50-03 t2; HELD (draft) |
| 1.2 | C | "Propose a decision" is a local action link at the top, not a primary button under the intro. | CLOSE 50-03 t2 (in-flight gives the words; the place is this phase's) |
| 1.3 | C | "Record a meeting" is not on the page (the in-flight branch hides the row of sub-tabs it sat in). The canvas has it as a button beside "Propose a decision", for organizers. | CLOSE 50-03 t2 |
| 1.4 | C | "Deadline examples" (link to screen 23) is missing. | CLOSE 50-03 t2 |
| 1.5 | L | Two lists, "Open decisions" and "Recorded results", each with a heading. The canvas has one list: each item is its title, a state badge and one line. | CLOSE 50-03 t2 |
| 1.6 | W | Heading "Recorded results" ("recorded", 11-26). | CLOSE 50-03 t2 (the heading goes with 1.5) |
| 1.7 | W | Each item shows "@type opened @date" and "Respond by: …" or "Deadline: …". These are not on the canvas. | CLOSE 50-03 t3 |
| 1.8 | W | Open item: built "@responded of @roster have responded."; canvas "9 of 12 people have responded." | CLOSE 50-03 t3 |
| 1.9 | W | Agreed and closed-for-participation items: the canvas adds "· 9 responded; 8 needed". | CLOSE 50-03 t3 |
| 1.10 | W | "Ended · result being recorded" → "Ended · result being worked out". | CLOSE 50-03 t3; HELD |
| 1.11 | W | "This records a decision. It does not authorize or send a payment." under the list goes. | CLOSE 50-03 t2; RULING (D20, D26, working answer 5) |
| 1.12 | C | "House stream" link: not built, and the canvas takes it out. | RULING (R-07): no difference |
| 1.13 | W | A decision that pays someone: its payment line and state. | NEWER: One Door screen 1, 44-07 t3 |
| 1.16 | L | Order: the canvas draws open, blocked and ended first, then the closed states, with the meeting report last, and no dates. The ended item and the meeting-report item carry no line. | CLOSE 50-03 t3. "Newest first" inside each group is the plan's sort, because the canvas draws no dates (P8). |
| 1.14 | W | Meeting report item: built adds "Meeting of @date", "Human-confirmed…", "Decided by: @body"; the canvas shows the title and "Meeting report" only. | CLOSE 50-03 t3 |
| 1.15 | B | Empty page, the first list, "Decision rules". | NEWER: 47-02 (Decisions in every group screens 2 and 3) |

## Screen 2: Propose a decision (`/group/{g}/decisions/new`)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 2.1 | W | Page title "Start a decision" (route) → "Propose a decision". | CLOSE 50-04 t2 (routing; after 47-02 merges) |
| 2.2 | W | Intro sentence. | NEWER: 47-02 t7 owns the string; the canvas draft is the same words; HELD |
| 2.3 | C | One box, "The decision" (the first line is its title). The canvas has two fields: "What should the group decide?" (one line) and "Details". | CLOSE 50-04 t2 (stored as today: the title line, a blank line, the details; no schema change) |
| 2.4 | C | "Type of decision" radios → a "Kind of decision" select. | CLOSE 50-04 t2 |
| 2.5 | C | Options: Everyday / Money / "Change the rules" → "Everyday decision" / "Changing the rules". The money kind goes; a decision that pays someone gets the money rule. | CLOSE 50-04 t3; RULING (working answer 4, One Door A6). **Waits on One Door's "pays someone" part (44.1-02 / 44-06)**: until it is on the form, the money kind stays (otherwise no money decision can be made). This is a named condition, not a silent difference. |
| 2.6 | C | "Up to $" amount field for a money decision. | NEWER: One Door (A1 one exact amount, inside "This decision pays someone"); leaves with 2.5 |
| 2.7 | C | "This decision pays someone" (closed part). | NEWER: One Door screens 2 and 3, 44.1-02 |
| 2.8 | L | Order. Built: intro, type, rules list, text, amount, proposed rules, who can read, facilitator. Canvas: question, details, kind, pays-someone, facilitator, who can read, the group's rule, respond by, links, confirm, button. | CLOSE 50-04 t2 |
| 2.9 | W | "This group's rules" as a list of every kind's rule → h3 "The group's rule", then the chosen kind's rule as one sentence with the numbers ("at least 8 of the 12 people who decide …"), "That is two-thirds …", and "Respond by: <date>". | CLOSE 50-04 t3; the sentences HELD |
| 2.10 | C | "Read the group's rules" (→ screen 22) and "See who decides" (→ screen 20) are missing. | CLOSE 50-04 t3; 50-07 gives members the list page (working answer 6) |
| 2.11 | C | Confirm tick box "I confirm the text, the people who decide, the group's rule and the closing time." is missing (it must be ticked). | CLOSE 50-04 t2; words HELD |
| 2.12 | C | Button "Open decision" → "Propose decision". | CLOSE 50-04 t2; RULING (D26) |
| 2.13 | W | "This records a decision…" on the form goes. | CLOSE 50-04 t2; RULING (D20, D26, answer 5) |
| 2.14 | W | Who can read: labels Public / Whole community / This group only, limited to the group. Built matches. | RULING (R-03, R-12): no difference |
| 2.15 | W | The sentence under "Who can read this?" is missing. | CLOSE 50-04 t2; HELD |
| 2.16 | B | The Facilitator select lists every member. Canvas: the same. | (no difference) |

## Screen 3: Propose a change to the rules (`/group/{g}/decisions/new?type=rule_change`)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 3.1 | L | Built: the ordinary form with "Change the rules" chosen and a "Proposed rules" fieldset ("Now: 2/3 of the roster responds within 7 days." and number fields). Canvas: its own page titled "Change our group's rules", with "Now" and "Proposed" as sentences, "Why change these rules?", the change's own rule sentence, Respond by, who can read, "Propose this change". | CLOSE 50-04 t4 |
| 3.2 | C | Number fields to edit the proposed rules: not drawn on screen 3, but "with the rules filled in to edit" is the approved caption of Decisions in every group, screen 3. | RULING (D32): the fields stay, and the "Proposed" sentences follow them (no-JS: on preview). NAMED: the fields' own labels have no approved words; the built ones are kept and listed. |
| 3.3 | C | No title field on the canvas. | CLOSE 50-04 t4: the title is the page's own heading, stored as the first line. NAMED (question N1) |
| 3.4 | W | "Why change these rules?" is the text box's label (built: "The decision"). | CLOSE 50-04 t4 |
| 3.5 | W | Rule sentences with "of the people who decide on it". | CLOSE 50-04 t4; HELD |
| 3.7 | C | Screen 3 draws no Facilitator, no kind select, no confirm tick box and no "Read the group's rules". It keeps "This records a decision. It does not authorize or send a payment." | CLOSE 50-04 t4 (hidden as drawn; the line stays; UI-SPEC P5, P6) |
| 3.6 | C | The preset from "Decision rules" (`?type=rule_change`). | NEWER: 47-02 t4 |

## Screens 4 to 6: an open decision (`/decision/{id}`, someone who decides)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 4.1 | L | Responding is on its own tab (`/decision/{id}/respond`). The canvas has the response card on the decision page, under the counts. | CLOSE 50-05 t3 (the form is on the page; `/respond` redirects to the page) |
| 4.2 | W | State: built h2 "Open" plus "Respond by: …"; canvas, one badge "Open · ends Nov 18 at 6:00 PM MST". | CLOSE 50-05 t2 |
| 4.3 | W | Built shows the type label ("Everyday decision") above the state. It is not on the canvas. | CLOSE 50-05 t2 |
| 4.4 | W | People line: built "Proposed by X · Facilitator: Y · <who can read>"; canvas "Facilitator: Avery · This group only". | CLOSE 50-05 t2 (D29 is kept: no names to non-members) |
| 4.5 | W | "Responses" list (names and choices) and "Earlier responses". The canvas shows counts only on screen 4. | RULING (D25: members of the group see names with answers): the list stays, under the response card. NAMED. "Earlier responses" moves to the history page (screen 17): CLOSE 50-06 t1 |
| 4.6 | C | Choices: built bare radios; canvas radios with one line each ("I support this proposal." …). | CLOSE 50-05 t3 |
| 4.7 | W | "Reason" with "Needed for a block. For agree and stand aside, a reason is optional." → "Explain your response or suggest an alternative" with "Optional", and the hint "A block needs a reason, so the group knows what to work on. …". | CLOSE 50-05 t3 |
| 4.8 | C | "Save response" → "Record my response" and "Change my response". Screen 4 draws both side by side. | CLOSE 50-05 t3; NAMED in part (UI-SPEC P4): one button at a time. "Record my response" before a first answer, "Change my response" (that answer preselected) after it. Both would save the same thing. |
| 4.9 | W | "Responses can change … closes it early …". | NEWER: 47-02 t7 owns the string; HELD (same words) |
| 4.10 | C | Discussion: none on the decision page. Canvas: "Discussion", the comments, "Add to the discussion", "Post comment". | CLOSE 50-05 t5, **after phase 43 merges** (its card record holds the comments, D-04 and D-21; D30 members only). If 43 has not merged when the lane reaches it: NAMED, "the discussion is on the proposal's page (43)". |
| 4.11 | C | "Replace or withdraw" and "View history" links on the page: built has a tab, and no history. | CLOSE 50-05 t2, 50-06 t1 |
| 4.12 | W | "This records a decision…" stays on a decision that pays nobody. A decision that pays someone: One Door's box. | NEWER: 44-07 (the panels slot) |
| 5.1 | W | "11 of the 12 people who decide on it have agreed. You have not responded yet." is missing. | CLOSE 50-05 t3; HELD |
| 5.3 | L | Screen 5 draws only the card (radios without their lines, no Optional, no hint) and leaves out the rest of the page. | NAMED (UI-SPEC P3): screen 5 is the screen 4 page in another state. The parts screen 4 draws stay. |
| 5.2 | W | "Everyone else who decides on it has agreed. …" (bold, in the card). | NEWER: 47-02 t7 words; the place is CLOSE 50-05 t3 |
| 6.1 | W | Blocked: built "An active block prevents agreement. Responses can still change before closing." → "One active block prevents agreement. The decision stays open until <date>." | CLOSE 50-05 t4; HELD |
| 6.2 | W | Counts as "10 agree · 0 stand aside · 1 block · 1 awaiting response" (built: the full counts line). | CLOSE 50-05 t4 |
| 6.3 | W | The active block's reason quoted ("Jamie: “…”"). | CLOSE 50-05 t4 (members only, D25) |
| 6.5 | L | Screen 6 draws no response card. The page keeps screen 4's card for someone who decides, because it is the same page in another state, and "Respond or change response" leads to it. | NAMED (Codex pass 2, finding 3); 50-05's look test checks the blocked page with the card |
| 6.4 | C | "Work on a replacement" (proposer or facilitator) and "Respond or change response". | CLOSE 50-05 t4. Once `/respond` redirects, the second link goes to the card on the same page (`#your-response`) (UI-SPEC P3) |

## Screens 7 to 15: results (`/decision/{id}`, a closed decision)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 7.1 | L | Built: type label, h2 state, state line, text, rules, people, counts, deadline, closed, "Responses are final.", links in sentences, responses. Canvas: each result screen has its own layout (UI-SPEC screens 7 to 15, P1). Screens 7 to 10: title, badge, reason, counts, "Closed: …" / "Original deadline: … · people who decide on it: 12", three links. Screens 11 and 12: short counts and one line, "Closed <date> · people who decide on it: 12". Screen 13: no counts, the disabled button and "Back to Decisions". Screen 14: "Back to Decisions" only. Screen 15: h2 only, with no title or badge, and one link. | CLOSE 50-05 t4, each screen as drawn |
| 7.2 | W | Agreed: the canvas adds "Three people did not respond." (the count in words). | CLOSE 50-05 t4 |
| 7.3 | W | "opening roster: 12 people" → "people who decide on it: 12". | NEWER: 47-02 t7; HELD |
| 7.4 | C | "View original text and history", "Propose a linked decision" (opens screen 2 with the text filled in) and "Back to Decisions" are missing. | CLOSE 50-05 t4, 50-06 t1; the link word HELD |
| 7.5 | W | "A payment for this decision needs separate approval in the Fund." and "See the linked payment in the Fund". | RULING (D20): not built today: no difference |
| 7.7 | C | Once a decision already has a linked decision (it was replaced, or someone proposed a linked one), its page shows "View linked decision" in place of "Propose a linked decision". Only one successor is allowed. | NAMED (Codex pass 2, finding 4) |
| 7.6 | W | "Responses are final." as its own line (built on every closed decision). On the canvas it is only inside early-agreed's sentence. | CLOSE 50-05 t4 |
| 8.1 | W | Closed with a block: built "Not agreed. A block remained at the deadline." → "Not agreed. A block remained, although enough people responded." (when enough responded; otherwise the built sentence: no approved screen for that state, NAMED). | CLOSE 50-05 t4 |
| 11.1 | W | Withdrawn because someone stopped deciding: canvas names the person, "Jamie stopped deciding while the decision was open. The decision was withdrawn; Jamie's block remains in its history." Built has the general sentence (47-02 t7 rewords it). | CLOSE 50-05 t4; HELD; the name is read from the list history (members only) |
| 11.2 | W | Withdrawn by the proposer or facilitator: no canvas state. | NAMED: the built sentence stays |
| 11.3 | W | "Reason given: …" (the withdraw reason). | CLOSE 50-06 t1: moves to the history page |
| 12.1 | W | "New text needs a new decision with fresh responses. The old text and block stay here." | CLOSE 50-05 t4; HELD |
| 12.2 | W | "This round replaces an earlier one. View linked round" / "A linked new round replaced this one." | CLOSE 50-06 t1: the history page holds the link ("View linked decision", HELD) |
| 13.1 | C | Ended: a disabled "Responses closed" button; "Back to Decisions". | CLOSE 50-05 t4 |
| 13.2 | W | "Ended · result being worked out" and its sentence. | CLOSE 50-05 t4; HELD |
| 14.1 | L | Agreed early: the title, then the "Agreed" badge (working answer 7); "All 12 people who decide on it agreed. …". Built: "Everyone on the opening roster agreed, so it closed early." (47-02 t7 rewords it differently). | CLOSE 50-05 t4; HELD. Where 47's draft and the canvas draft differ, the canvas wins once answered. |
| 15.1 | W | Rule change agreed: h2 "Agreed — group rules changed", one sentence with the new rules, the counts, "Read the proposal and its original rules". Built: "Agreed" and a "Proposed rules" list. | CLOSE 50-05 t4; the sentence HELD |
| 15.3 | L | "Read the proposal and its original rules" leads to the history page, which also shows the proposal and the original and proposed rules. That block's layout is not drawn. | NAMED (Codex pass 1, finding 8): the canvas draws the link but no page for it |
| 15.2 | W | An open rule change (no canvas screen): its proposed rules list. | NAMED: kept as built |

## Screen 16: Replace or withdraw (`/decision/{id}/change`)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 16.1 | W | Title "Withdraw or replace" → "Replace or withdraw a decision". | CLOSE 50-02 t2 (in the form's title callback, so routing is not touched); HELD |
| 16.2 | L/C | Built: one form with "What to do" radios, "New text", "Why" and "Save". Canvas: two parts. "New proposal text", "Reason for replacing", "Propose a linked decision"; then h3 "Withdraw this decision", "Reason", "Withdraw decision". | CLOSE 50-02 t2 (two buttons; each checks only its own fields) |
| 16.3 | W | Intro: built "Only the person who proposed … Replacing starts a linked new decision; …" → "A new text starts a new decision. The earlier text and every response stay in the history." and, at the foot, "Only the proposer or facilitator can replace or withdraw an open decision. Nobody can remove someone else's response or declare agreement by hand." | CLOSE 50-02 t2; HELD |
| 16.4 | C | Money "Up to $" and rule-change fields when replacing those kinds: no canvas state. | NAMED: kept (One Door changes the money part) |
| 16.5 | B | The organizer is refused unless they proposed or facilitate it. | As drawn: no difference (audit finding answered) |

## Screen 17: Original text and history (`/decision/{id}/history`, new)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 17.1 | L/W/C | Not built. Canvas: title, the decision's title, a timeline (proposed with N deciding and the facilitator; each block with its reason; each changed response; replaced or withdrawn with the reason), "View linked decision", "Back to Decisions". | CLOSE 50-06 t1 (from stored rows: the round, its responses with history, the predecessor and successor, the withdraw reason) |
| 17.3 | W | History entries the canvas does not draw: withdrawn with its reason, earlier responses, a dispute, a new member, an empty history. | CLOSE 50-06 t1 toward screens 17b and 17c, drawn 11-26 and **not yet approved**. Their words are HELD until the owner answers. |
| 17.2 | B | Who reads it: whoever reads the decision; names only as on the decision page (D25, D29). | CLOSE 50-06 t1 |

## Screen 18: Record a meeting decision (`/group/{g}/decisions/meeting`)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 18.1 | W | Intro: built "Record a decision the group made at a meeting. Name who decided, …" → "Save an attributed report of a decision made in a meeting. This does not create online responses." (approved). | CLOSE 50-02 t1 |
| 18.2 | L | Field order: built title, decided, date, minutes, who, method, confirmer, who can read. Canvas: title, date, who made it, method, source or minutes, what was decided, confirmed by, who can read. | CLOSE 50-02 t1 |
| 18.3 | W | "Human-confirmed meeting report · no online responses collected" under the button is missing. | CLOSE 50-02 t1 |
| 18.4 | C | "Confirmed by" options: canvas "Avery · facilitator", "Maya · recorder named by the organizer"; built names only. | NAMED (question N2): no role at a meeting is stored; names only |
| 18.5 | C | "Who can read this?" | RULING (R-03): built already; no difference |
| 18.6 | B | The page of a saved meeting report: no canvas screen. | NAMED: kept as built |

## Screen 19: Your notices (`/decision-notices`)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 19.1 | W | The four headings and lines: "A decision was proposed" / "There is a new decision to read in <group>.", and so on. Built has the 11-12 words with "round" and "recorded". | CLOSE 50-02 t3 (`ConsensusNotice::words`; the email uses the same words); HELD |
| 19.2 | C | "Open the decision" → "Open decision". | CLOSE 50-03 t4 (controller; after 47-02) |
| 19.3 | W | Built "Notices appear here while you belong to the group. After you leave or are removed, they stop." → "Notices follow your existing preferences while you belong to the group. After you leave or are removed, its notices stop, even where you can still read a page you wrote." | CLOSE 50-03 t4; RULING (R-01) |
| 19.4 | W | "You have no notices." (no canvas state). | NAMED: kept |

## Screen 20: The people who decide (`/group/{g}/decisions/roster`)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 20.1 | W | The title, summary, heading, fieldset, action, button, error, description and status words. | NEWER: 47-02 t6 (ruled, word for word) |
| 20.2 | W | The summary's other sentences ("Twelve people decide in this group." …, the reading sentence). | CLOSE 50-07 t2; HELD |
| 20.3 | L | Built: two lists, "On the roster" (47: "The people who decide") and "Other members of the group" with standings. Canvas: one list of the people who decide, each with a role word. | CLOSE 50-07 t2: one list with role words (working answer 8); the standings move to the list's history (screen 21) |
| 20.4 | C | "Who" select / "Change" radios / "Why" → "Member" select / "Action" select / "Reason". "Approve to respond to decisions" → "Approve a new member" (approved 11-12; 47-02 t6 has no word for it). | CLOSE 50-07 t2 |
| 20.5 | W | "Propose it again for the people who decide now." after the 47 description. | CLOSE 50-07 t2; HELD |
| 20.6 | C | "Who can change this?" (drawn open), "Leave this group" (Open Social's leave page), "Remove a member" (Open Social's member removal, organizers), "Read the history of this list" (→ screen 21). | CLOSE 50-07 t2 |
| 20.7 | W | "This records a decision…" on the list page: not on the canvas. | CLOSE 50-07 t2 |
| 20.9 | L/W | The member's read-only view of the list. | CLOSE 50-07 t1 toward screen 20b, drawn 11-26 and **not yet approved**; words HELD |
| 20.10 | C | A confirm step for "Stop this person deciding" (the laptop lead, 11-26). | CLOSE 50-07 t5 toward screen 20c, **not yet approved**; HELD |
| 20.11 | C | A confirm step for "Remove a member" (the laptop lead, 11-26). | CLOSE 50-07 t5 toward screen 20d, **not yet approved**; HELD. Open Social's own removal confirm page is restyled to this drawing. |
| 16.6 | C | "Withdraw decision" has no confirm step. | As drawn (the laptop lead, 11-26): no difference |
| 20.8 | B | **Members may read this page; only organizers change it** (working answer 6). Built: organizers only. | CLOSE 50-07 t1 (an access change with its own test) |

## Screen 21: History of the people who decide (`/group/{g}/decisions/roster/history`, new)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 21.1 | L/W/C | Not built (the rows exist: `RosterAudit`). Canvas: one block per change: "Jamie no longer decides"; Changed by · role; Saved; Reason; Before / after; the withdrawn decision it caused, with "Read the withdrawn decision"; "Back to the people who decide". | CLOSE 50-06 t2; words HELD except 47 t6's "no longer decides" |
| 21.3 | W | Kinds of change on the list's history the canvas does not draw (approved, removed by an organizer, dispute). The canvas draws only "<name> no longer decides". | CLOSE 50-06 t2 toward screens 21b and 21c, drawn 11-26 and **not yet approved**; words HELD |
| 21.2 | B | Who reads it: organizers only (reasons can be personal). The canvas does not say. | NAMED (question N3) |

## Screens 22 and 23: the group's rules and the deadline examples (new pages)

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 22.1 | L/W/C | Not built. `/group/{g}/decisions/rules`: "Your group's rules", the rule sentences from the group's rules, "Propose a change to the rules" (a button, for people who decide; → screen 3), "See deadline examples", "New rules do not change decisions that are already open." | CLOSE 50-06 t3; RULING (working answer 9) |
| 23.1 | L/W/C | Not built. `/group/{g}/decisions/deadlines`: the approved table and sentences, and two links to example results. | CLOSE 50-06 t3. NAMED: the two example links go to nothing real on a site; they are drawn as plain text (question N4) |

## Screens 24 to 26: refusal, failed save, loading

| # | Kind | Difference | Disposition |
|---|---|---|---|
| 24.1 | W | A person who may not read a decision gets the site's plain "Access denied". Canvas: "You can't read this record" and its two sentences, naming the group. | CLOSE 50-06 t4. NAMED in part: the group's name is shown only to someone who may see that the group exists; otherwise the sentence reads without it (privacy, G1). |
| 25.1 | W | A failed response save: built is a message ("Someone else is changing this right now. …" or a refusal sentence). Canvas: "Your response wasn't saved", "Something went wrong. Your saved response has not changed.", "Try again …", "Return to the decision". | CLOSE 50-05 t3 (the failure message on the decision page uses the canvas words); the 47-02 refusal sentences stay below it. NAMED in part (UI-SPEC P2): the failure is shown at the top of the decision page, not on a page of its own. "Return to the decision" goes to the card (`#your-response`). A form post that fails comes back to the form. |
| 26.1 | L | "Loading the decision": a page that loads in parts. | NAMED: the site draws each page whole, so there is no loading state |

## Not this phase's (listed for completeness)

- **Set-up pages:** `/group/{g}/setup` becomes a redirect (47-03 t6).
- **Fund, payment, stream and leaver screens:** out by R-07 and R-09 (canvas NOTES.md).
- **Leave page words in a general group:** a todo (50-QUESTIONS.md, T1).

## Counts

These counts include the rows added from the UI contract's corrections (50-UI-SPEC.md, P1 to P10). The table has 120 rows (116, plus 20.9, 20.10, 20.11 and 16.6 added after the drawings of 11-26; 17.3 and 21.3 moved from NAMED to CLOSE). Each row is counted once, by its first disposition in this order: CLOSE, NEWER, NAMED, RULING, none.

| Disposition | Rows | Which |
|---|---|---|
| CLOSE (this phase builds it) | 88 | Every row marked CLOSE. 21 of them build a draft word (HELD), and 7 also carry a NAMED part: 3.3, 4.5, 4.8, 4.10's fallback, 23.1, 24.1 and 25.1. Row 2.5 carries a named condition: it waits on One Door's "pays someone" part. |
| NEWER (another phase builds the newer screen) | 11 | F1 (in-flight); 1.13, 2.6, 2.7, 4.12 (One Door, 44 / 44.1); 1.15, 2.2, 3.6, 4.9, 7.3, 20.1 (phase 47) |
| NAMED (stays, with its reason) | 13 | 3.2, 5.3, 6.5, 7.7, 11.2, 15.2, 15.3, 16.4, 18.4, 18.6, 19.4, 21.2, 26.1 (11.2, 15.2, 15.3, 18.6, 19.4: the laptop lead's ruling of 11-26, NAMED with real screenshots after the build) |
| RULING, nothing to build | 4 | 1.12, 2.14, 7.5, 18.5 |
| no difference (checked) | 4 | F4, 2.16, 16.5, 16.6 |

**The named-change list for the laptop lead** has three parts:
- the 20 named items: the 13 NAMED rows, plus the NAMED parts of the 7 CLOSE rows above. Row 2.5's condition goes with them;
- the 24 HELD rows' draft words;
- the redraw's own changes from the 11-12 canvas: 43 words changed and 14 taken out, each with its ruling (canvas NOTES.md).
