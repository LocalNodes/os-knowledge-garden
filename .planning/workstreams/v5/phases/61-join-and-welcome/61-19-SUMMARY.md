---
phase: 61-join-and-welcome
plan: 19
subsystem: testing
tags: [compare, drawing, built-note, uat, gap-closure, stop]

requires:
  - phase: 61-join-and-welcome
    provides: "Plan 18's records of cut 6a26f298d880b0bae8511694d8498bdc725b0fc1 (pictures, fundsoff.txt, signin-on.txt, the walk folder)"
provides:
  - "The 22 pictures of one cut beside the drawing, the 18 drawn figures, and the read of all 22 pairs (test-results/p61/frame-read.txt)"
  - "The rewritten built note (27 differences: decided=6 stock=11 lane=9 other=1) and 61-UAT.md with results (pass 5, issue 2, stock cannot give 3)"
affects: [61-10]

requirements-completed: [JOIN-01, JOIN-02, JOIN-03, JOIN-04, JOIN-05, JOIN-06]
plan_head_before: ef3e6ee92b63a52a076ac9fe9380bdae460382d3
plan_head_after: b2b4a43c2f057eac09c08aabfa8a7caeb148905f
commits: 2

actuals:
  tokens: 60000
  tasks: 2
  commits: 2

coverage:
  - id: D1
    description: "The 22 pictures of the cut sit beside the drawing, the 18 drawn figures are rendered, and every pair has a read entry"
    requirement: JOIN-06
    verification:
      - kind: command
        ref: "Task 1 automated verify, printed TASK1-VERIFY-PASS (re-run after the read record was tidied)"
        status: pass
    human_judgment: false
  - id: D2
    description: "No lane-built difference is open and no test of 61-UAT.md keeps the result issue"
    requirement: JOIN-06
    verification:
      - kind: command
        ref: "Task 2 automated verify: its tail checks fail on purpose (note count line lane=9, two tests keep the result issue)"
        status: fail
    human_judgment: true
    rationale: "Whether the open lane differences are fixed, accepted as they are or reclassed is the lead's decision; this plan only reports them"

duration: 95min
completed: 2026-11-30
status: complete
---

# Phase 61 Plan 19: The closing compare of the built pages with the drawing Summary

**Task 2's verify FAILS on purpose: 9 lane-built differences are still open (`differences=27 decided=6 stock=11 lane=9 other=1`) and two tests of 61-UAT.md keep the result issue (2 and 10). Plan 10 must not start until these are fixed or ruled on.**

## The cut

`cut=6a26f298d880b0bae8511694d8498bdc725b0fc1` (the `cut=` line of both `test-results/p61/signin-on.txt` and `fundsoff.txt`). `git diff --quiet <cut> HEAD -- html recipes tests docker scripts` held at the start and at the end; `git status --porcelain -- html recipes tests docker scripts` is empty. The walked group is gid 1 (`# pages: group 1, member sage_clearwater, organizer mira_solano; exit 0`).

## Task 1 (tracer): pictures, drawn figures, read record

No tracked file changed, so no task commit. The verify printed `TASK1-VERIFY-PASS`.

- **22 pictures copied** into `~/Code/localnodes/lead-handoff/questions/` (each `cmp`-equal to plan 18's record): `phase-61-{first,unchecked,accepted,hidden,signin-off,signin-on}-{1280,390}.png` from `test-results/p61/shots/`, and from the fresh-kind leg `choice-a` (member topics), `changed` (member rules), `publish` (organiser publish), `list` (organiser acceptances), `refused` (member acceptances, now the 403 page), each at 1280 and 390. `choice-b` has none (D-03).
- **18 drawn figures** taken by the untracked `test-results/p61/drawing-frames.mjs` (Playwright, Chrome channel, the drawing opened as a local file, every other request aborted) into `test-results/p61/drawing/<frame>-<1280|390>.png` for choice-a, first, unchecked, accepted, publish, changed, list, refused, hidden.
- **Read.** Every pair was opened at its own width beside its drawn figure and read against the drawing's markup and styles. The two sign-in pages were read against plan 18's recorded lines. A second pass, after review, opened three drawn figures not looked at in the first pass (refused-390, hidden-1280, hidden-390) and tidied the record so every `- ` line is a difference that maps to a note line. Full record, `test-results/p61/frame-read.txt` (untracked, gitignored):

```
cut=6a26f298d880b0bae8511694d8498bdc725b0fc1
# Read of each built picture beside the drawn figure of its frame (test-results/p61/drawing/<frame>-<width>.png), at its own width, against the drawing's markup and styles (.phone rules for 390).
# Tags in [] are my own handles for the note: G = same on every group page; the kind is decided in Task 2.
# Site pieces of every picture that are not the page (the site's name "Cut walk", Montserrat against the site font weights, the floating assistant button that a full-page capture leaves mid-page) are not differences of the pages and are not listed.

frame=choice-a width=1280 picture=phase-61-choice-a-1280.png drawn=choice-a
- [G-header] a picture header with the group name, description, "Access permissions" and "New post"; drawn: a white header with the name and "Open group · Demo · You're a member"
- [G-strip] strip reads Stream, About, Events, Quick polls, Topics, More with Topics active and Rules behind More; drawn: Stream, Events, Topics, Rules, More
- [G-side] left column holds the stats card (9 members, 5 events, 4 topics), "Joined", "See group information", then "Create Topic" and a Filter form; drawn: no side column on this page
- [msg-style] the prompt box has a teal edge and a close mark; drawn: plain blue box, no close mark
- [msg-bold] the prompt's rules name is plain text; drawn: bold
- [topics-heading] no "Topics" heading above the sentence; the sentence sits directly under the prompt box
- [create-topic] "Create Topic" is in the side column; drawn: "Create topic" main button beside the sentence under the heading
- [topics-list] stock topic cards with filter replace the drawn page; no separate welcome card with "Welcome to Cloudberry Circle", its line and "Open discussion"; the welcome shows only as the topic card "Say Hello"
# same words in the prompt and "Read the rules" as a bordered button (as drawn)
- [decided] choice (b) not built

frame=choice-a width=390 picture=phase-61-choice-a-390.png drawn=choice-a
- [G-header] picture header with "Access permissions" and "New post"; drawn white header with the role line
- [G-side] stats card, "Joined", "See group information", "Create Topic" and a Filter button sit above the tab strip
- [G-strip] strip shows Quick polls, Fund, Topics, Votes scrolled; Rules not in view; drawn: Stream, Events, Topics, Rules, More in one row
- [msg-style] prompt box teal edge and close mark
- [msg-bold] rules name not bold
- [topics-heading] no "Topics" heading; sentence under the prompt
- [create-topic] "Create Topic" not beside the sentence
- [topics-list] topic cards; no welcome card with "Open discussion"

frame=first width=1280 picture=phase-61-first-1280.png drawn=first
- [G-header] [G-strip] [G-side] as on every group page (hero picture; extra tabs About and Quick polls; Rules active and next to Topics; left column with stats and Joined)
- [side-card] "Your acceptance" is a card under the Joined card with a divider line and no gap (drawn: a separate card to the right of the rules, 32 px gap)
- [msg-style] join message has a teal edge and close mark; words equal
- [heading-size] rules name "Shared care — first" about 32 px; drawn 18 px
- [decided] extra line "How the group agreed: Agreed at the first meetup" between the name and the lead-in
- [rules-text] rules lines are plain paragraphs without numbers; drawn: a numbered list
- [small-lines] "Published ..." line at body size and dark; drawn: small muted
- [card-space] about 30 px more empty space under "Accept rules" in the rules card than drawn (a single line in the note with the publish card)
same: "Group Rules" heading, lead-in words, tick box and its label with red star, "You're agreeing to ..." small line, "Accept rules" main button

frame=first width=390 picture=phase-61-first-390.png drawn=first
- [G-header] hero picture, "Menu" in place of Home and Explore
- [G-side] stats card, Joined, and the "Your acceptance" card sit above the strip; drawn: card below the rules
- [strip-clip] strip shows two clipped rows (Stream, About; Decisions, Members) and no active Rules tab in view; drawn: one row, Rules active
- [msg-style] join message teal edge, close mark
- [heading-size] rules name about 32 px
- [decided] "How the group agreed" line
- [rules-text] plain paragraphs
- [small-lines] "Published" line at body size
same: "Group Rules" heading, lead-in, tick box, hint, main button

frame=unchecked width=1280 picture=phase-61-unchecked-1280.png drawn=unchecked
- [G-header] [G-strip] [G-side] as in first (this picture's strip has no Topics tab, Rules active; Stream, About, Events, Quick polls, Rules, More)
- [side-card] "Your acceptance" card under Joined, no gap
- [msg-style] error box light red with close mark; the box label bold, not underlined; words equal to drawn "I agree to the group rules: Agree to the group rules to save your acceptance."
- [heading-size] rules name large
- [decided] "How the group agreed" line
- [rules-text] plain paragraphs
- [small-lines] "Published" line body size
same: one top message and one plain red line under the box, above "You're agreeing to ..."; no bubble; "Accept rules" main button

frame=unchecked width=390 picture=phase-61-unchecked-390.png drawn=unchecked
- [G-header] [G-side] as in first-390
- [strip-clip] strip two clipped rows (Stream, About; Topics, Decisions), Rules out of view
- [msg-style] error box light red with close mark
- [heading-size] [decided] [rules-text] [small-lines] as at 1280
same: top message and under-box line, hint, main button

frame=accepted width=1280 picture=phase-61-accepted-1280.png drawn=accepted
- [G-header] [G-strip] [G-side] as in first
- [side-card] "Your acceptance" card under Joined, divider, no gap
- [msg-style] green message with close mark
- [msg-bold] "You accepted Shared care — first." not bold name; drawn bold
- [heading-size] rules name 32 px, welcome title 24 px, "Your acceptance" 24 px; drawn 18 px
- [decided] "How the group agreed" line; welcome title "Say Hello" for "Welcome to Cloudberry Circle"
- [rules-text] plain paragraphs
- [small-lines] "Published" line and "You can read your acceptance here. Organisers can read the group's list." at body size; drawn small muted
same: rules card and welcome card as two cards; "Open welcome discussion" main button; Member, Rules, Accepted on record

frame=accepted width=390 picture=phase-61-accepted-390.png drawn=accepted
- [G-header] [G-side] as in first-390 (the "Your acceptance" card sits above the strip, drawn: after the welcome card)
- [strip-clip] strip two clipped rows (Stream, About; Topics, Decisions), Rules out of view
- [msg-style] [msg-bold] [heading-size] [decided] [rules-text] [small-lines] as at 1280
same: two cards, main button

frame=publish width=1280 picture=phase-61-publish-1280.png drawn=publish
- [G-header] hero picture with "New post", "Invite" and an edit pencil; [G-strip] strip Stream, About, Events, Quick polls, Fund, Rules, More with Rules active; [G-side] left column with stats card only
- [decided] "How the group agreed" text field with its example hint where the drawing has "Decision agreeing to this change" choice
- [rules-box] Rules box about 106 px high and full width; drawn 210 px high and 370 px wide
- [card-edge] a second rounded card edge shows under the "New rules" card with an empty band between; about 45 px more empty space at the bottom of the card than drawn
same: card headed "New rules", field order name, Rules, What changed, labels and hints, sentence above the buttons, "Publish rules" main, "Cancel" bordered

frame=publish width=390 picture=phase-61-publish-390.png drawn=publish
- [G-header] [G-side] [G-strip] (strip scrolled, Rules active in view)
- [indent] heading "Publish Group Rules" starts 20 px further in than the card's edge; drawn: aligned with the card
- [decided] agreement line; [rules-box] short box; [card-edge] second card edge and empty space
same: field order, sentence, buttons

frame=changed width=1280 picture=phase-61-changed-1280.png drawn=changed
- [G-header] [G-strip] [G-side] as in first; [side-card] under Joined, divider
- [msg-style] teal info box with close mark; [msg-bold] new rules name not bold
- [heading-size] name 32 px and "What changed" 24 px; drawn 18 px and 16 px bold
- [decided] "How the group agreed" line after "What changed"
- [rules-text] plain paragraph, no numbers; [small-lines] "Published" line
same: earlier acceptance record (Member, Rules, Accepted on) and "You haven't accepted Walk rules: changed." in the card; tick box, hint, main button

frame=changed width=390 picture=phase-61-changed-390.png drawn=changed
- [G-header] [G-side] ("Your acceptance" card above the strip) [G-strip] (scrolled, Rules active in view)
- [indent] "Group Rules" heading 20 px further in than the card
- [msg-style] [msg-bold] [heading-size] [decided] [rules-text] [small-lines]

frame=list width=1280 picture=phase-61-list-1280.png drawn=list
- [G-header] hero picture with "New post", "Invite", edit pencil; [G-strip] Rules active; [G-side] left column with stats card
- [small-lines] "Scroll sideways if needed to see rules and dates." at body size and touching the "Back to rules" button; drawn small muted with a gap
- [table-look] table has bold black header cells, a grey shaded row and square grey borders; drawn teal header cells, white rows, rounded wrapper
same: heading "Rules Acceptance", intro sentence, "Back to rules" bordered button, columns Member, Rules, Accepted on

frame=list width=390 picture=phase-61-list-390.png drawn=list
- [G-header] [G-side] [G-strip] (Rules active in view)
- [indent] "Rules Acceptance" heading 20 px further in than the content
- [small-lines] [table-look]
- [table-wrap] the three columns wrap into narrow cells (Walk rules: first on three lines) and nothing scrolls sideways; drawn: one line per cell, third column scrolled off

frame=refused width=1280 picture=phase-61-refused-1280.png drawn=refused
- [refused-case] heading "Access denied"; drawn "Access Denied"; a thin rule at the right of the page; the same sentence
same: plain page on the page background, no group frame

frame=refused width=390 picture=phase-61-refused-390.png drawn=refused
- [refused-case] heading "Access denied", in a bar under the header (drawn: heading on the page background, no bar)
same: sentence, plain page

frame=hidden width=1280 picture=phase-61-hidden-1280.png drawn=hidden
- [hidden-case] heading "Page not found" (drawn "Page Not Found"); header shows Sign up and Log in, with Search only in the drawn header
same: the sentence "The requested page could not be found."; no group name or rules name

frame=hidden width=390 picture=phase-61-hidden-390.png drawn=hidden
- [hidden-heading] the heading is not seen: the signed-out header wraps to two rows and covers it
- [hidden-case] header Sign up and Log in
same: sentence

frame=signin-off width=1280 picture=phase-61-signin-off-1280.png drawn=none
same
# read against plan 18's recorded line `signin: h1=Log in name=1 pass=1 wallet=0 email_link=0 manager=0`: heading "Log in", name and password fields, no wallet, email link or manager control; stock page

frame=signin-off width=390 picture=phase-61-signin-off-390.png drawn=none
same
# the page's heading is under the two-row signed-out header (stock navbar); no drawing frame, so not a difference; the recorded line holds

frame=signin-on width=1280 picture=phase-61-signin-on-1280.png drawn=none
# read against plan 18's lines `login_h1=Sign in`, `order=Sign in>Use a browser wallet>Email me a sign-in link>Manager sign-in`, `shown: sign_in=0 wallet=0 email_link=1 manager=1`, `password_fields_plain=0`: heading "Sign in", "Email me a sign-in link" and "Manager sign-in" shown, no password field
- [signin-card] the card reads "Signing in with a browser wallet is not available right now. Use Sign in instead." while no Sign in control is shown

frame=signin-on width=390 picture=phase-61-signin-on-390.png drawn=none
# the same recorded lines hold at 390: heading, email link, Manager sign-in
- [signin-card] the same card line with no Sign in control
```

## Task 2: the built note and 61-UAT.md

Commits: `e30bfcf5e` (61-UAT.md results), `b2b4a43c2` (test 2 kept as issue and counts, after review of this plan's own result). The note lives outside the repository: `~/Code/localnodes/lead-handoff/questions/phase-61-group-rules-built.md`.

Last line of the note (counted from its lines, matched by the verify's own counter): `differences=27 decided=6 stock=11 lane=9 other=1`.

Difference lines of the new note, with kind:

| # | Frames | Difference (short) | Kind |
|---|---|---|---|
| 1 | choice-a | choice (b) not built | decided (D-03) |
| 2 | publish, first, changed | agreement line where the drawing has the decision choice | decided (D-05) |
| 3 | first, accepted | welcome title "Say Hello" | decided (D-24) |
| 4 | first | stock join message left as it is | decided (D-24) |
| 5 | choice-a | joined by another route sees the prompt | decided (D-21) |
| 6 | choice-a, changed | never-accepted prompt "Please read and accept {name}." | decided (D-08a) |
| 7 | all group pages | Open Social's hero header, no role line | stock: group--hero.html.twig |
| 8 | all group pages | Open Social's extra tabs, Rules behind More on topics | stock: social_group.links.task.yml line 13, layout--sky.css |
| 9 | first, unchecked, accepted, changed | message boxes' colour, edge, close mark | stock: status-messages.html.twig |
| 10 | first..list | side column left at 1280, merged card, no gap | stock: page--sky.html.twig 68-72, cards--sky.css 68-76, layout--sky.css 42-45 |
| 11 | first, accepted, changed | side card above the content on a phone | stock: layout--sky.css 109-115, layout.css 82-84 |
| 12 | choice-a | no "Topics" heading, "Create Topic" in side column | stock: pagetitleblock yml, group_add_topic_block yml |
| 13 | choice-a | filter form and topic cards | stock: views.view.group_topics.yml |
| 14 | publish | Rules box 106 px and full width | stock: textarea.html.twig 22, form-controls.css 100-102 and 170-173 |
| 15 | refused | "Access denied" lower case | stock: system.routing.yml 13 |
| 16 | hidden | "Page not found" lower case, signed-out header, heading under the wrapped header at 390 | stock: system.routing.yml 21, navbar.css 192-195 |
| 17 | list | table look | stock: base.css 561-590 |
| 18 | first, unchecked, accepted, changed | rules name, "What changed", "Your acceptance" and welcome headings far larger than drawn | lane |
| 19 | first, unchecked, accepted, changed | rules text as plain paragraphs, no numbered list | lane |
| 20 | first, accepted, changed, list | "Published", "You can read ..." and "Scroll sideways ..." lines at body size, not small and muted | lane |
| 21 | accepted, changed, choice-a | rules name in the messages not bold | lane |
| 22 | publish, first, changed | second card edge under the "New rules" card, extra space | lane |
| 23 | choice-a | no welcome card with "Open discussion" on the topics page | lane |
| 24 | list | at 390 the table wraps and does not scroll sideways | lane |
| 25 | first, unchecked, accepted (390) | tab strip two clipped rows, Rules out of view | lane (untraced) |
| 26 | changed, publish, list (390) | heading 20 px further in than the card | lane (untraced) |
| 27 | signin-on | card says "Use Sign in instead" while no Sign in control shows | another lane's: money lead's todo |

**Sentences "For the owner's look:"** (each stock line ends with one; no message was sent to anyone):

- 7: "the group's header is Open Social's own block, so every group page shows stock's header without the visibility and role line."
- 8: "the strip's list of tabs comes from Open Social and only the Rules tab is ours."
- 9: "the message colour, edge and close mark are Open Social's."
- 10: "the side column's place and its merged card are Open Social's sky layout, and the acceptance card has stock's padding inside it."
- 11: "Open Social puts the side column before the content on a phone and hides its bottom region there."
- 12: "Open Social hides the page title on every topics page and puts "Create Topic" in the side column, so changing either changes every group."
- 13: "the topics list is Open Social's view and only the prompt above it is ours."
- 14: "stock drops a text box's rows and its closest taller box is 106 px, which is what is built."
- 15: "the heading is core's own words, and the sentence below it is the same as drawn."
- 16: "the page is core's own not-found page under Open Social's fixed header, and no group or rules name shows."
- 17: "it is Open Social's table, which the drawing asks for, and its look is not the drawing's."

**Stock by file, not in the plan's own list.** The plan's list of parts stock cannot give names 8 items; the plan's rule is that stock may be claimed only for a part made by a stock file, cited by path, and the verify only checks for an `html/` path. These five lines are classed stock on that rule but their parts are not named in the plan's list, so the lead can accept or reclass them: the list table's look (line 17, `socialbase/assets/css/base.css`), the side column on the left at 1280 (part of line 10, `layout--sky.css` lines 42-45), the signed-out header and the heading hidden under its second row on a phone (line 16, `socialbase/assets/css/navbar.css`), the Rules box's width (part of line 14), and the error's bold top label (part of line 9). Lines 7 to 9 and 12 to 15 are the plan's own named parts. The `Sign up`/`Log in` header links in the hidden frame are in line 16.

## 61-UAT.md, test by test

`status: complete`, `updated: 2026-11-30T12:02:00Z`, Summary `total: 10 passed: 5 issues: 2 stock_cannot_give: 3`:

| Test | Result | Why |
|---|---|---|
| 1 strip on publish and list | pass (cut) | Rules active on both pages at 1280 and 390 |
| 2 headings | issue | all three headings are there, but at 390 on changed, publish and list the heading starts about 20 px further in than the card (lane, untraced) |
| 3 button kinds | pass (cut) | main buttons and bordered buttons as drawn |
| 4 acceptance card | stock cannot give (first pair) | card gap at 1280 and place on a phone, with stock files |
| 5 lead-in sentence | pass (cut) | sentence under the name on every state, the agreement line (decided) sits between |
| 6 unticked error | pass (cut) | one top message and one plain line, no bubble |
| 7 sentence on topics page | stock cannot give (choice-a pair) | no "Topics" heading, "Create Topic" in side column |
| 8 refused frame | stock cannot give (refused pair) | behaviour as built (403 on the same address), only core's lower-case heading differs |
| 9 rules and welcome in cards | pass (cut) | one card for the rules, own card for the welcome |
| 10 publish form | issue | second card edge and extra space (lane); Rules box 106 px (stock) |

I first marked test 2 pass; after review I set it to issue because the heading's place differs at one of the two widths the test names. If the lead rules that position is outside the test, test 2 goes back to pass (passed 6, issues 1).

## Failing checks

**Task 2's automated verify fails on purpose** at its last two checks: the note's last line is `lane=9` not `lane=0`, and `result: issue` is still in 61-UAT.md (tests 2 and 10). Everything before that in the verify passes (cut line, no "For the laptop lead:", no second-read heading, the four decided keywords, the counting awk with no `bad`, the last line equal to the counted line, every named picture exists, 61-UAT.md complete with consistent counts, no tracked change under `html recipes tests docker scripts`). **Plan 10 does not start.** No todo was written and no fix was made.

Lane-built differences still open, with their pictures:

1. Headings far larger than drawn (rules name about 32 px, "What changed", "Your acceptance" and welcome title about 24 px, against 18 px and 16 px): `phase-61-first-1280.png`, `phase-61-accepted-1280.png`, `phase-61-changed-1280.png`, `phase-61-first-390.png`.
2. Rules text as plain paragraphs, no numbered list (the page prints the body through the plain text format): `phase-61-first-1280.png`, `phase-61-changed-1280.png`, `phase-61-first-390.png`.
3. "Published", "You can read your acceptance here ..." and "Scroll sideways ..." at body size and dark, not small and muted; "Scroll sideways" touches "Back to rules": `phase-61-first-1280.png`, `phase-61-accepted-1280.png`, `phase-61-list-1280.png`.
4. The rules name in the success, changed-rules and prompt messages is not bold: `phase-61-accepted-1280.png`, `phase-61-changed-1280.png`, `phase-61-choice-a-1280.png`.
5. Publish: a second rounded card edge under the "New rules" card, and extra space at the card bottom (also about 30 px under "Accept rules" in the rules card): `phase-61-publish-1280.png`, `phase-61-publish-390.png`, `phase-61-first-1280.png`, `phase-61-changed-1280.png`. (test 10)
6. Topics page: no separate welcome card with "Open discussion"; the welcome shows only as the topic card "Say Hello": `phase-61-choice-a-1280.png`, `phase-61-choice-a-390.png`.
7. List at 390: columns wrap into narrow cells and nothing scrolls sideways: `phase-61-list-390.png`.
8. Tab strip on the three funds-off phone pictures shows two clipped rows with Rules out of view, while the fresh-kind phone pictures show one row; not traced to a stock file: `phase-61-first-390.png`, `phase-61-unchecked-390.png`, `phase-61-accepted-390.png`.
9. Heading about 20 px further in than the card on the changed, publish and list phone pictures; not traced to a stock file: `phase-61-changed-390.png`, `phase-61-publish-390.png`, `phase-61-list-390.png`. (test 2)

Lines 18 to 26 of the table above are these nine. Items 8 and 9 are classed lane only because no stock file was found that makes them while the same stock strip and heading render correctly in other pictures; the lead may reclass them.

**Another lane's, apart (never a failing check here):** the funds-on sign-in card line (`signin-on`, `phase-61-signin-on-1280.png`, `phase-61-signin-on-390.png`), the money lead's todo `2026-11-29-wallet-unavailable-line-names-a-hidden-sign-in-button.md`. Counted as `other=1`.

## Deviations from Plan

None - plan executed as written. The verify's failing tail is the plan's stop, not a deviation. Notes: (a) after the first pass I split the phone-strip clipping out of the stock line into its own lane line and turned test 2 to issue, after a review of the work (the first pass had classed both more kindly); (b) no node repair, fix or todo was attempted.

## Known Stubs

None.

## Threat Flags

None. No tracked code changed; T-61-44 mitigation held: stock only with a stock file's path, decided only for the six named decisions, another lane's only for the sign-in card line.

## State updates

`state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.record-session` and every other STATE step were skipped (concurrent phases lane rule); STATE.md and state.json were not touched. ROADMAP progress updated through `roadmap update-plan-progress` only. REQUIREMENTS.md left alone. Stop point: plan 19 complete with a failing verify; plan 10 waits for the lead's ruling on the nine lane differences.

## Self-Check: PASSED

- Files exist: `test-results/p61/frame-read.txt`, 18 figures under `test-results/p61/drawing/`, 22 pictures and the note under `~/Code/localnodes/lead-handoff/questions/`, `61-UAT.md`.
- Commits `e30bfcf5e` and `b2b4a43c2` are on the branch; `commits: 2` measured from `ef3e6ee92..b2b4a43c2`.
- Task 1's verify printed `TASK1-VERIFY-PASS`; Task 2's verify was run as far as it can pass and fails at its last two checks by design.
