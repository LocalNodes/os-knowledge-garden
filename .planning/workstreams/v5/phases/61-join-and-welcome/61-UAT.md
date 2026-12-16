---
status: complete
phase: 61-join-and-welcome
source: [61-01-SUMMARY.md, 61-02-SUMMARY.md, 61-03-SUMMARY.md, 61-04-SUMMARY.md, 61-05-SUMMARY.md, 61-06-SUMMARY.md, 61-07-SUMMARY.md, 61-08-SUMMARY.md, 61-09-SUMMARY.md, 61-12-SUMMARY.md, 61-13-SUMMARY.md, 61-14-SUMMARY.md, 61-15-SUMMARY.md, 61-16-SUMMARY.md, 61-17-SUMMARY.md, 61-18-SUMMARY.md, 61-19-SUMMARY.md, 61-20-SUMMARY.md, 61-21-SUMMARY.md, 61-22-SUMMARY.md]
started: 2026-11-29T00:00:00Z
updated: 2026-11-30T15:56:44Z
---

## Current Test

[testing complete]

The closed-list read of tests 1 to 16 was made at cut 639228d7ffb639f2876c6dbb44207798c8d82a84 (plan 61-22), on plan 61-21's pictures and plan 61-20's six tab strip pictures.

The closing read was made at cut 6a26f298d880b0bae8511694d8498bdc725b0fc1 at both widths (1280 and 390): all 22 pictures were read beside the drawing's own rendered frames (plan 61-19). Nine differences the lane built are still open in the built note; two belong to a test below (test 2, the heading's place at 390, and test 10, the publish form's card) and the other seven were found by this read outside the ten tests.

The acceptance test of this phase is the owner's drawing, `~/Code/localnodes/lead-handoff/questions/phase-61-group-rules-drawing.html` (D-03). Plan 61-09 compared the built pages on a site from cut 48c810014 with it, frame by frame at 1280 (the 390 pictures were taken, not each compared), and wrote `~/Code/localnodes/lead-handoff/questions/phase-61-group-rules-built.md` (19 differences: 6 decided in 61-CONTEXT, 4 stock cannot give, 9 built differently by the lane). The standing rule for the drawing: a difference the lane built is fixed; a decided one stays; a stock-only gap is built as the closest stock with a picture pair.

The journey lead then read the drawing's own markup and styles (not only its text) beside the pictures `phase-61-unchecked-1280`, `-accepted-1280`, `-publish-1280`, `-list-1280`, `-changed-1280` and `-first-390`. That second read corrected three of the first nine (tests 4, 5 and 6 below: the drawing's side column, the order of the lead-in sentence, and the drawing's own top error line) and found differences the first read missed (the "Group Rules" heading at 1280, the button kinds, the rules and welcome cards, the publish form's order and box size). Built note line 50 (the sign-in card) is not a test here; see the end of the Summary.

Each test below is one lane difference. Tests 1 and 2 are also the walk's own failing check (plan 61-09 Task 2's verify: `BROKEN LOOK ... no active tab in the strip`, in the fresh leg's summary, the moved leg's summary and the moved leg's enable-after.txt).

Where a test's cause turns out to be stock's (a theme template, a stock region, a stock view, a stock event subscriber) and closing it would need a change to Drupal core, Open Social or a contrib module, the drawing rule applies: the closest stock part is built, a picture pair goes beside the drawing, and the test is marked stock cannot give.

## Tests

### 1. The group's tab strip on the publish page and the acceptance list
expected: /group/{id}/rules/publish and /group/{id}/rules/acceptances show the group's tab strip with "Rules" marked active, at 1280 and 390, as the rules page does
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84

### 2. Page headings
expected: each page carries the drawing's page heading at 1280 and 390: "Group Rules" on the rules page, "Publish Group Rules" on the publish page, "Rules Acceptance" on the acceptance list
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84
note: "Journey lead, 2026-11-30: the test asks that the three headings be carried at both widths, and they are. The 20 px indent at 390 is test 15."
severity: cosmetic

### 3. Button kinds
expected: "Accept rules" and "Publish rules" are the main (filled) button, as "Open welcome discussion" already is; "Back to rules" on the acceptance list and "Cancel" on the publish page are plain bordered buttons; "Back to rules" opens /group/{id}/rules
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84

### 4. Where the "Your acceptance" card sits, and its frame
expected: the card is a side-column card, as the drawing's default says ("the member's acceptance in the side column, below it on a phone"): at 1280 in the side column with the stock card's inner padding and the stock gap from the card above; at 390 below the rules and the accept form, not above the tabs
result: stock cannot give
pictures: phase-61-first-1280.png, phase-61-first-390.png
reported: "At cut 639228d7ffb639f2876c6dbb44207798c8d82a84 the card is in the side column with stock's card padding (closest stock built). What stock cannot give: the card has no gap from the join card above it at 1280, because Open Social's sky layout puts the side column in one merged card with a divider line (html/profiles/contrib/social/themes/socialblue/templates/layout/page--sky.html.twig lines 68-72 and html/profiles/contrib/social/themes/socialblue/assets/css/cards--sky.css lines 68-76); and on a phone it sits above the tab strip and the rules, because the side column comes first below 900 px (html/profiles/contrib/social/themes/socialblue/assets/css/layout--sky.css lines 109-115 and html/profiles/contrib/social/themes/socialbase/assets/css/layout.css lines 82-84)."

### 5. The rules page's lead-in sentence
expected: on every state of the rules page (first, unticked, accepted, changed) the line "These are the rules for taking part in {group}." sits under the rules' name and above the rules text, as the page's own words (D-25)
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84

### 6. The error for an unticked accept
expected: as drawn in frame 2: a message at the top reading "I agree to the group rules: Agree to the group rules to save your acceptance.", whose label links to the box; and the plain line "Agree to the group rules to save your acceptance." directly under the box, tied to it for screen readers, above the "You're agreeing to ..." line; no bordered bubble with its own close mark
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84

### 7. Where "You can keep posting while you read the new rules." sits
expected: on the topics page the sentence sits under the topic list's heading, as drawn, not inside the prompt above the list
result: stock cannot give
pictures: phase-61-choice-a-1280.png, phase-61-choice-a-390.png
reported: "At cut 639228d7ffb639f2876c6dbb44207798c8d82a84 the sentence is its own line right under the prompt and above the topic list (closest stock built). What stock cannot give: a \"Topics\" heading to sit under, because Open Social hides the page title on every topics page (html/profiles/contrib/social/modules/social_features/social_core/config/optional/block.block.socialblue_pagetitleblock_content.yml), and the \"Create topic\" button beside the sentence, which is Open Social's side-column block (html/profiles/contrib/social/modules/social_features/social_group/config/optional/block.block.socialblue_group_add_topic_block.yml lines 11-12)."

### 8. The refused frame
expected: a member who opens a rules page they may not use (the publish page, the acceptance list) of a group they can see gets Drupal's own refusal page, "Access Denied: You are not authorized to access this page.", on that address (D-26); a members-only group keeps its "not found" for everyone who is not a member (D-20, D-20a)
result: stock cannot give
pictures: phase-61-refused-1280.png, phase-61-refused-390.png
reported: "At cut 639228d7ffb639f2876c6dbb44207798c8d82a84 a member who opens the list or publish address gets Drupal's own 403 page on that address, with the sentence \"You are not authorized to access this page.\" What stock cannot give: the heading reads \"Access denied\" in lower case where the drawing says \"Access Denied\", because that is core's own title (html/core/modules/system/system.routing.yml line 13)."

### 9. The rules and the welcome in cards
expected: on the rules page the rules (name, lead-in, text, "Published" line, and the accept form while unaccepted) sit in one white card, and after accepting the welcome ("Say Hello", its line and "Open welcome discussion") sits in its own card below it, as drawn; stock card markup, no look of our own
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84

### 10. The publish form's layout
expected: the fields sit in one card headed "New rules"; "How the group agreed" comes first (where the drawing's decision field sits, D-05); the "Rules" box is tall (the drawing's 210 px, about eight lines); the sentence "Publishing asks members to accept these rules. Earlier acceptances stay with the earlier rules." comes after the fields, just above the buttons
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84
note: "At cut 639228d7ffb639f2876c6dbb44207798c8d82a84 the card, the order (How the group agreed first), the sentence above the buttons, Publish rules and Cancel are as drawn, and no second card edge or empty band shows under the New rules card (phase-61-publish-1280.png, phase-61-publish-390.png). The Rules box height (10b) stays the built note's one stock line for the Rules box and does not decide this test; the card's extra space at its bottom is a stock line of the note."
severity: cosmetic

### 11. Small muted lines
expected: the "Published …" line, "You can read your acceptance here. Organisers can read the group's list." and "Scroll sideways if needed to see rules and dates." print small and muted, as drawn (`.small`, `.hint`), using a stock class (for example `help-block` or `text-muted`)
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84
severity: cosmetic

### 12. The rules name bold in messages
expected: in the accepted, changed-rules and prompt messages the rules' name is bold (`<strong>`), as drawn
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84
severity: cosmetic

### 13. The acceptance list scrolls sideways on a phone
expected: at 390 the list is one stock responsive table that scrolls sideways (the drawing's default and the page's own sentence), not cells squeezed into narrow wraps
result: pass
cut: 639228d7ffb639f2876c6dbb44207798c8d82a84
severity: minor

### 14. Card titles at the stock card-title size
expected: the rules' name and the welcome's title use the stock card title markup if stock prints card titles smaller than the current headings; if stock's card title is not smaller, this test is stock cannot give (the drawing's 18 px is its own stylesheet)
result: launch-gate
todo: 2026-11-30-card-titles-at-the-stock-card-title-size-launch-gate.md
reported: "At cut 639228d7ffb639f2876c6dbb44207798c8d82a84 the rules' name and the welcome title are stock card titles at 16 px (was 32 px and 24 px; the drawing's 18 px is not stock's, a stock line of the built note); still different: the line What changed and the heading Your acceptance print at about 24 px where the drawing has 16 px bold and 18 px (phase-61-first-1280.png, phase-61-accepted-1280.png, phase-61-changed-1280.png, phase-61-changed-390.png). Lane-built by the rule: the stock card-title class on the rules' name was not tried on these two, so it is not fixed again."
severity: cosmetic

### 15. The page heading lines up with the cards at 390
expected: at 390 the page heading starts at the cards' left edge, as drawn
result: stock cannot give
pictures: phase-61-changed-390.png, phase-61-publish-390.png, phase-61-list-390.png
reported: "At cut 639228d7ffb639f2876c6dbb44207798c8d82a84 the page heading starts about 20 px further in than the cards' left edge at 390 on the changed, publish and list pictures. What stock cannot give: no stock class or element keeps the page title and moves it on a phone alone; the title takes 20 px of padding on every side (html/profiles/contrib/social/themes/socialbase/templates/system/page-title.html.twig lines 20-24 and html/profiles/contrib/social/themes/socialbase/assets/css/base.css lines 1011-1014) and loses its left padding only from 600 px up (base.css lines 1636-1645)."
severity: cosmetic

### 16. The tab strip at 390 on the funds-off site
expected: first find whether this is ours: take a stock tab page (the group's Stream or Events) at 390 on the funds-off site with the same driver; if it clips the same way, the cause is not the rules pages and the test is stock cannot give (or a driver artifact); if only the rules pages clip, fix it
result: launch-gate
todo: 2026-11-30-the-tab-strip-on-a-phone-on-a-site-without-funds-launch-gate.md
reported: "At cut 639228d7ffb639f2876c6dbb44207798c8d82a84 the three funds-off phone pictures still show the tab strip as two clipped rows with no tab marked and Rules out of view (phase-61-first-390.png, phase-61-unchecked-390.png, phase-61-accepted-390.png); the six tab strip pictures (phase-61-tabstrip-stream-resized-390.png and the five like it) and the changed, publish and list phone pictures show one row with the active tab in view. The earlier look did not reproduce the clip and found no stock file or driver cause, so it is not traced and not fixed again."
severity: minor

## Second round (journey lead, 2026-11-30)

Plan 61-19 read the pictures from cut 6a26f298d and stopped the phase before the gate, as planned: tests 2 and 10 open and nine lane-built lines in the built note. The journey lead sorted the nine as follows.

**The rule for "lane-built" from now on:** a difference is lane-built only when a stock element or class on our own markup gives the drawn point. Pixel sizes, colours and spacing that come from the drawing's own stylesheet and that no stock element or class gives are the theme's (stock cannot give).

**The closed list:** the next compare re-checks tests 1 to 16 below and nothing else. A difference first seen after this round goes to a launch-gate todo, not to another fix round (the two-round breaker, declared before the round starts).

- Rules text as plain paragraphs, no numbered list: decided (D-24, "Rules are plain text with paragraphs").
- No welcome card with "Open discussion" on the topics page: already covered by the note's stock line for Open Social's topics view and by D-24 (the welcome keeps "Say Hello"); not a new line.
- Test 2: pass (see the test); the 390 indent is test 15.
- The five stock lines 61-19 added with their stock paths (the list table's look, the side column on the left, the signed-out header at 390, the Rules box's width, the error's bold top label): accepted as stock.
- Open: test 10 and tests 11 to 16.
- Closed at cut 639228d7ffb639f2876c6dbb44207798c8d82a84 (plan 61-22): 10 tests pass (1, 2, 3, 5, 6, 9, 10, 11, 12, 13), 4 are stock cannot give (4, 7, 8, 15) and 2 are launch-gate (14, 16), each with a todo file and a row in .planning/LAUNCH-GATE.md; none keeps the result issue.

## Summary

total: 16
passed: 10
issues: 0
stock_cannot_give: 4
launch_gate: 2
pending: 0
skipped: 0
blocked: 0

Not a test here, by the journey lead's reading: built note line 50 (the funds-on sign-in card says "Use Sign in instead." while no "Sign in" control is shown). It comes from the local walk site having no outside network, so the wallet script never loads, and its text lives in `localnodes_web3`, which this lane does not change; it is a todo for the money lead (`2026-11-29-wallet-unavailable-line-names-a-hidden-sign-in-button.md`).

## Gaps

- truth: "The publish page and the acceptance list show the group's tab strip with Rules marked active, at 1280 and 390"
  status: resolved
  reason: "Canvas comparison, plan 61-09 built note line 44; walk BROKEN LOOK 'no active tab in the strip' on both pages, both widths, fresh and moved legs"
  severity: major
  test: 1
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "The rules page, the publish page and the acceptance list carry the headings 'Group Rules', 'Publish Group Rules' and 'Rules Acceptance' at 1280 and 390"
  status: resolved
  reason: "Canvas comparison, plan 61-09 built note line 45, and the journey lead's second read (the rules page shows 'Group Rules' only on the phone)"
  severity: major
  test: 2
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "'Accept rules' and 'Publish rules' are main buttons; 'Back to rules' and 'Cancel' are plain bordered buttons; 'Back to rules' opens the rules page"
  status: resolved
  reason: "Canvas comparison, plan 61-09 built note line 46, and the journey lead's second read"
  severity: minor
  test: 3
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "The 'Your acceptance' card is a side-column card with the stock card's padding and gap at 1280, and sits below the rules and the accept form at 390"
  status: stock cannot give
  reason: "Canvas comparison, plan 61-09 built note line 47, restated by the journey lead's second read against the drawing's default for one rules page"
  severity: minor
  test: 4
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "Every state of the rules page shows 'These are the rules for taking part in {group}.' under the rules' name and above the rules text"
  status: resolved
  reason: "Canvas comparison, plan 61-09 built note line 48, order corrected by the journey lead's second read"
  severity: cosmetic
  test: 5
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "An unticked accept shows the drawing's top message 'I agree to the group rules: Agree to the group rules to save your acceptance.' and the plain line 'Agree to the group rules to save your acceptance.' under the box, with no bubble or close mark"
  status: resolved
  reason: "Canvas comparison, plan 61-09 built note line 49, corrected by the journey lead's second read (the drawing has both lines)"
  severity: minor
  test: 6
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "On the topics page 'You can keep posting while you read the new rules.' sits under the topic list's heading"
  status: stock cannot give
  reason: "Canvas comparison, plan 61-09 built note line 42"
  severity: cosmetic
  test: 7
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "A viewer who can see a group but may not use one of its rules pages gets 'Access Denied: You are not authorized to access this page.' on that address; members-only groups keep 'not found'"
  status: stock cannot give
  reason: "Canvas comparison, plan 61-09 built note line 43; D-26"
  severity: minor
  test: 8
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "The rules sit in one stock card and the welcome in its own stock card below it"
  status: resolved
  reason: "The journey lead's second read of the drawing's frames 1, 2, 3 and 5"
  severity: cosmetic
  test: 9
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "The publish form's fields sit in one 'New rules' card with 'How the group agreed' first and a tall Rules box, and the explaining sentence sits after the fields above the buttons"
  status: resolved
  reason: "Canvas comparison, plan 61-09 built note line 45, and the journey lead's second read of the drawing's frame 4"
  severity: cosmetic
  test: 10
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "Published, acceptance-hint and scroll-hint lines print small and muted with a stock class"
  status: resolved
  reason: "Plan 61-19 compare at cut 6a26f298d; journey lead's second-round list"
  severity: cosmetic
  test: 11
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "The rules' name is bold in the accepted, changed and prompt messages"
  status: resolved
  reason: "Plan 61-19 compare at cut 6a26f298d; journey lead's second-round list"
  severity: cosmetic
  test: 12
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "At 390 the acceptance list is a stock responsive table that scrolls sideways"
  status: resolved
  reason: "Plan 61-19 compare at cut 6a26f298d; journey lead's second-round list"
  severity: minor
  test: 13
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "Card titles use the stock card-title markup where stock prints them smaller"
  status: launch-gate
  reason: "Plan 61-19 compare at cut 6a26f298d; journey lead's second-round list"
  severity: cosmetic
  test: 14
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "At 390 the page heading lines up with the cards' left edge"
  status: stock cannot give
  reason: "Plan 61-19 compare at cut 6a26f298d; journey lead's second-round list"
  severity: cosmetic
  test: 15
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
- truth: "At 390 on the funds-off site the tab strip shows one row with Rules marked, or the clipping is shown to be stock's or the driver's"
  status: launch-gate
  reason: "Plan 61-19 compare at cut 6a26f298d; journey lead's second-round list"
  severity: minor
  test: 16
  root_cause: ""
  artifacts: []
  missing: []
  debug_session: ""
