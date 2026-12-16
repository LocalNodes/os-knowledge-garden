# Phase 47: each page and the approved canvas screen it implements

Rule (owner, through the laptop lead, RULES-FOR-LANES-1125 line "CHANGED 11-26 01:56"): **the approved canvas is the acceptance test.** Canvas folder: `~/Code/localnodes/lead-handoff/decisions-every-group-canvas/` (approved 2026-11-26 with a go to build, register D32). Pictures: desktop 1280 wide, phone 390 wide. A live drawing of each is at `index.html?shot=<create|member|organizer>&frame=<desktop|phone>`.

## Pages with an approved screen

| # | Page and state | Plan, task | Canvas screen |
|---|---|---|---|
| A1 | Create a group, General chosen, Open to join ticked | 47-03 t3 | Screen 1: `01-create-desktop.png`, `01-create-phone.png` |
| A2 | Decisions page, a member, open group, nobody decides, no decisions | 47-02 t2 | Screen 2: `02-member-desktop.png`, `02-member-phone.png` |
| A3 | Decisions page, the organizer, open group, nobody decides, no decisions (the first-list box with 5 of N shown, organizer plus two ticked) | 47-02 t2-t4 | Screen 3: `03-organizer-desktop.png`, `03-organizer-phone.png` |

## States described only in the canvas captions (words approved, no picture)

The words are approved but there is no drawn layout. The fallback for layout is the drawn screen next to it.

| # | Page and state | Plan, task | Caption it follows | Layout fallback |
|---|---|---|---|---|
| C1 | Create a group, House chosen (preview line for House) | 47-03 t3 | Screen 1 caption: "If House is chosen, the line under the choice reads …" | A1 |
| C2 | Create a group, Request to join or Invite only (hint "Members decide automatically.") | 47-03 t3 | Screen 1 caption | A1 |
| C3 | Create a group, "What are the rules?" opened | 47-03 t3 | Screen 1 caption (the rules sentence) | A1 |
| C4 | Decisions page in a group people ask or are invited to join, organizer and member: no box, "Propose a decision" at once | 47-02 t2 | Screen 3 caption: "In a group people ask or are invited to join …" | A3 without the box |

## Pages this phase adds or changes with NO approved screen

**GO for all nine (the laptop lead, 11-26, through the chief):** they are built from the canvas's captions and his answers, with no drawing first. The rule-change page is included: it is the existing new-decision page with the kind chosen and the rules filled in. A real screenshot of each, desktop and phone, goes to him as a NAMED CHANGE before it ships.

| # | Page and state | Plan, task | What changes | Neighbouring page used as fallback |
|---|---|---|---|---|
| N1 | Group edit page: the kind field (organizers) | 47-03 t4 | new field; Type field hidden | A1 (same field) |
| N2 | Decisions page after the first list, someone on the list (sees "Propose a decision") | 47-02 t2 | the box goes; "Decision rules" line stays | the in-flight branch's built page (its walk screenshots) |
| N3 | Decisions page, open group, list has people, a member NOT on it (Q3's sentence) | 47-02 t2 | one sentence, if Q3 is answered A | A2 |
| N4 | Decisions page, a list that had people and is now empty: the organizer's sentence and link, the member's sentence | 47-02 t2 | in-flight words, kept for this state | A3 / A2 |
| N5 | Screen 3 with "Show all" used (every member listed) | 47-02 t3 | expanded list | A3 |
| N6 | New-decision page reached from "Decision rules" (rule-change chosen, rules filled in) | 47-02 t4 | preset only; the page is otherwise unchanged | Screen 3 caption: "'Decision rules' opens 'Propose a decision' about the rules, with the rules filled in to edit." (words only) |
| N7 | Decisions page and decision page on a fresh demo site, with one example decision open | 47-04 | content only; no layout change | the built decisions pages |
| N8 | Members page showing a kind's words (Q1 = A) | 47-03 t8 | role words for House groups | the built Members page |
| N9 | The list page (`/decisions/roster`): "roster" reworded to "the people who decide" (Q5 changed) | 47-02 t6 | words only; drafted strings in that task | the built list page |
| N10 | New-decision page and respond page: "roster" reworded, teal main button, intro gap (47-06, the laptop lead's ruling after the first-decision UI review) | 47-06 | words, button colour, spacing | the built pages (final-walk 16-new-decision, 11-respond); phase 50's house canvas screens 2 and 4 redraw both later (not approved) |

## Not a page

- `/group/{id}/setup` becomes a redirect to Decisions (47-03 t6, Q14). The Set up tab is removed.
- 47-01 has no screens. 47-05 is the walk.

## Acceptance step (every build task that touches A1 to N8)

Before the lane reports, it puts its built screenshot beside the canvas screen above, in the same state, desktop 1280 and phone 390. It then writes the differences under three heads:
- layout;
- every word a visitor reads;
- each control and what it does when used.

Each difference is fixed, or listed in the report as a **NAMED CHANGE** with its reason. None ships silently. For C rows the canvas caption is the reference for the words, and the drawn screen next to it for the layout. N rows use their fallback layout. Their screenshots go to the laptop lead as NAMED CHANGES before shipping (GO given 11-26).
