---
phase: 61-join-and-welcome
plan: 22
subsystem: testing
tags: [compare, drawing, built-note, uat, gap-closure, launch-gate, closed-list]

requires:
  - phase: 61-join-and-welcome
    provides: "Plan 21's pictures of cut 639228d7f, plan 20's six tab strip pictures and its second-round-fixes record"
provides:
  - "The 22 pictures of one cut and the six tab strip pictures beside the drawing, and the read of tests 1 to 16 on them (test-results/p61/closed-list-read.txt)"
  - "The rewritten built note (differences=23 decided=7 stock=13 lane=0 other=1 todo=2) and 61-UAT.md complete: 10 pass, 4 stock cannot give, 2 launch-gate, 0 issues"
  - "Two launch-gate todo files with their rows in .planning/LAUNCH-GATE.md"
affects: [61-10]

requirements-completed: [JOIN-01, JOIN-02, JOIN-03, JOIN-04, JOIN-05, JOIN-06]
plan_head_before: 32a87ef0a6d746f918c105510c0c1bd968f1df58
plan_head_after: a695b2eefb08bf788d10660a2fa186a65a22b992
commits: 1

actuals:
  tokens: 40000
  tasks: 2
  commits: 1

coverage:
  - id: D1
    description: "The 22 pictures of the cut and the six tab strip pictures sit beside the drawing, the 18 drawn figures are in place, and every test has a read entry for each of its frames and widths"
    requirement: JOIN-06
    verification:
      - kind: command
        ref: "Task 1 automated verify (exit 0) after the read record was written"
        status: pass
    human_judgment: false
  - id: D2
    description: "No test keeps the result issue; the note counts lane=0; each launch-gate item has its todo file and LAUNCH-GATE row; no stop line"
    requirement: JOIN-06
    verification:
      - kind: command
        ref: "Task 2 automated verify (exit 0)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Whether the classes are right: the two launch-gate items, the four stock lines and the ten passes"
    verification: []
    human_judgment: true
    rationale: "The reads are mine against the drawing; the journey lead rules on the launch-gate items and the owner looks at the stock lines"

duration: 95min
completed: 2026-11-30
status: complete
---

# Phase 61 Plan 22: The closed-list compare of the second round Summary

**Tests 1 to 16 of 61-UAT.md were re-checked on plan 21's pictures of cut 639228d7ffb639f2876c6dbb44207798c8d82a84 and close as 10 pass, 4 stock cannot give and 2 launch-gate (test 14, two heading sizes; test 16, the funds-off phone tab strip); no test keeps the result issue, no difference was first seen, no stop line was found, and the built note ends `differences=23 decided=7 stock=13 lane=0 other=1 todo=2`.**

## The cut

`cut=639228d7ffb639f2876c6dbb44207798c8d82a84` (the `cut=` line of both `test-results/p61/signin-on.txt` and `fundsoff.txt`); plan 20's `fixes_head=c2bb62793` is its ancestor; `git diff --quiet <cut> HEAD -- html recipes tests docker scripts` held at the start and at the end. The walked group is gid 1. No tracked file under `html`, `recipes`, `tests`, `docker` or `scripts` changed.

## Task 1 (tracer): pictures and read record

No tracked file changed, so no task commit; the verify (extracted from the plan, run as written) exited 0.

- **28 pictures copied** into `~/Code/localnodes/lead-handoff/questions/` and each `cmp`-equal to its source: `phase-61-{first,unchecked,accepted,hidden,signin-off,signin-on}-{1280,390}.png` from `test-results/p61/shots/`; from the fresh-kind leg `choice-a` (member topics), `changed` (member rules), `publish` (organiser publish), `list` (organiser acceptances), `refused` (member acceptances, Drupal's 403) each at both widths; and `phase-61-tabstrip-{stream,events,rules}-{resized,phone}-390.png` from `test-results/p61/before-6a26f29/shots/`. `choice-b` has none (D-03).
- **Drawn figures:** the 18 files in `test-results/p61/drawing/` were all present (newer than the drawing file) and used; none was taken again.
- **Read:** every built picture was opened beside its drawn figure (the drawn markup and `.phone` rules read for 390). I opened the drawn figures of first, unchecked, accepted, changed, publish, list, choice-a at 1280 and the 390 ones of first, unchecked, accepted, changed, publish, list; the refused, hidden and choice-a 390 drawn frames are plain markup read from the drawing's source, not opened as pictures. The four sign-in pictures were opened for the stop scan only. One honest caveat: the two `rules` tab strip pictures are plan 20's, taken on the earlier cut's code, so the rules' name in them still prints large; they were read for the strip only.
- **Stop scan:** none. The hidden pictures show no group or rules name; the refused pictures show Drupal's own 403 on the page's own address; the funds-on sign-in shows "Email me a sign-in link" and "Manager sign-in"; every page needed for a step opens.

### test-results/p61/closed-list-read.txt (in full)

```
cut=639228d7ffb639f2876c6dbb44207798c8d82a84
# Closed list read: tests 1 to 16 of 61-UAT.md only, each on its own frames at its own widths. Built pictures from plan 21's cut beside the drawn figures in test-results/p61/drawing/ (read with the drawing's markup and its .phone rules for 390); the six tab strip pictures are plan 20's.
# First-seen threshold, applied to every picture alike: a difference is listed when it changes what a line says, what kind of control it is, where a block sits, or a size or space a person sees at the page's normal size (more than about 10 px). A line pitch off by a few px (the side card's two-line hint at 1280 runs about 26 px apart, drawn about 20 px) is below it and is not listed. Site pieces (the site's name, the font's weights, the floating assistant button) are not differences of the pages.
# Kinds in [] are my handles for Task 2: [dec] decided, [stock], [lane] lane-built by the rule, [gate] launch-gate.

test=1 frame=publish width=1280 picture=phase-61-publish-1280.png
# strip shows Rules marked active; the extra stock tabs are the stock tab line of the note
same
test=1 frame=publish width=390 picture=phase-61-publish-390.png
# strip shows Rules marked active, scrolled so Rules is in view; the extra stock tabs are the stock tab line of the note
same
test=1 frame=list width=1280 picture=phase-61-list-1280.png
# strip shows Rules marked active; the extra stock tabs are the stock tab line of the note
same
test=1 frame=list width=390 picture=phase-61-list-390.png
# strip shows Rules marked active, scrolled so Rules is in view; the extra stock tabs are the stock tab line of the note
same
test=2 frame=first width=1280 picture=phase-61-first-1280.png
# heading Group Rules present at 1280; the 20 px indent at 390 is test 15
same
test=2 frame=first width=390 picture=phase-61-first-390.png
# heading Group Rules present at 390; the 20 px indent at 390 is test 15
same
test=2 frame=unchecked width=1280 picture=phase-61-unchecked-1280.png
# heading Group Rules present at 1280; the 20 px indent at 390 is test 15
same
test=2 frame=unchecked width=390 picture=phase-61-unchecked-390.png
# heading Group Rules present at 390; the 20 px indent at 390 is test 15
same
test=2 frame=accepted width=1280 picture=phase-61-accepted-1280.png
# heading Group Rules present at 1280; the 20 px indent at 390 is test 15
same
test=2 frame=accepted width=390 picture=phase-61-accepted-390.png
# heading Group Rules present at 390; the 20 px indent at 390 is test 15
same
test=2 frame=changed width=1280 picture=phase-61-changed-1280.png
# heading Group Rules present at 1280; the 20 px indent at 390 is test 15
same
test=2 frame=changed width=390 picture=phase-61-changed-390.png
# heading Group Rules present at 390; the 20 px indent at 390 is test 15
same
test=2 frame=publish width=1280 picture=phase-61-publish-1280.png
# heading Publish Group Rules present at 1280; the 20 px indent at 390 is test 15
same
test=2 frame=publish width=390 picture=phase-61-publish-390.png
# heading Publish Group Rules present at 390; the 20 px indent at 390 is test 15
same
test=2 frame=list width=1280 picture=phase-61-list-1280.png
# heading Rules Acceptance present at 1280; the 20 px indent at 390 is test 15
same
test=2 frame=list width=390 picture=phase-61-list-390.png
# heading Rules Acceptance present at 390; the 20 px indent at 390 is test 15
same
test=3 frame=first width=1280 picture=phase-61-first-1280.png
# Accept rules is the filled main button
same
test=3 frame=first width=390 picture=phase-61-first-390.png
# Accept rules is the filled main button
same
test=3 frame=accepted width=1280 picture=phase-61-accepted-1280.png
# Open welcome discussion is the filled main button
same
test=3 frame=accepted width=390 picture=phase-61-accepted-390.png
# Open welcome discussion is the filled main button
same
test=3 frame=publish width=1280 picture=phase-61-publish-1280.png
# Publish rules filled main, Cancel plain bordered
same
test=3 frame=publish width=390 picture=phase-61-publish-390.png
# Publish rules filled main, Cancel plain bordered
same
test=3 frame=list width=1280 picture=phase-61-list-1280.png
# Back to rules plain bordered
same
test=3 frame=list width=390 picture=phase-61-list-390.png
# Back to rules plain bordered
same
test=4 frame=first width=1280 picture=phase-61-first-1280.png
- "Your acceptance" is a card in the left side column under stock's Joined card, in one merged card with a divider and no gap, where the drawing puts a separate card right of the rules with a gap [stock]
test=4 frame=first width=390 picture=phase-61-first-390.png
- "Your acceptance" card sits above the tab strip and the rules, where the drawing puts it below the rules [stock]
test=4 frame=accepted width=1280 picture=phase-61-accepted-1280.png
- "Your acceptance" is a card in the left side column under stock's Joined card, in one merged card with a divider and no gap, where the drawing puts a separate card right of the rules with a gap [stock]
test=4 frame=accepted width=390 picture=phase-61-accepted-390.png
- "Your acceptance" card sits above the tab strip and the rules, where the drawing puts it below the rules [stock]
test=5 frame=first width=1280 picture=phase-61-first-1280.png
# "These are the rules for taking part in {group}." sits under the rules' name and above the rules text (the agreement line is between them, decided)
same
test=5 frame=first width=390 picture=phase-61-first-390.png
# "These are the rules for taking part in {group}." sits under the rules' name and above the rules text (the agreement line is between them, decided)
same
test=5 frame=unchecked width=1280 picture=phase-61-unchecked-1280.png
# "These are the rules for taking part in {group}." sits under the rules' name and above the rules text (the agreement line is between them, decided)
same
test=5 frame=unchecked width=390 picture=phase-61-unchecked-390.png
# "These are the rules for taking part in {group}." sits under the rules' name and above the rules text (the agreement line is between them, decided)
same
test=5 frame=accepted width=1280 picture=phase-61-accepted-1280.png
# "These are the rules for taking part in {group}." sits under the rules' name and above the rules text (the agreement line is between them, decided)
same
test=5 frame=accepted width=390 picture=phase-61-accepted-390.png
# "These are the rules for taking part in {group}." sits under the rules' name and above the rules text (the agreement line is between them, decided)
same
test=5 frame=changed width=1280 picture=phase-61-changed-1280.png
# "These are the rules for taking part in {group}." sits under the rules' name and above the rules text (the agreement line is between them, decided)
same
test=5 frame=changed width=390 picture=phase-61-changed-390.png
# "These are the rules for taking part in {group}." sits under the rules' name and above the rules text (the agreement line is between them, decided)
same
test=6 frame=unchecked width=1280 picture=phase-61-unchecked-1280.png
- top message "I agree to the group rules: Agree to the group rules to save your acceptance." in stock's red message box, label bold not underlined, close mark [stock, accepted line]
- plain red line under the box above "You're agreeing to ..." matches; no bubble
test=6 frame=unchecked width=390 picture=phase-61-unchecked-390.png
- same top message and under-box line as at 1280; label bold, close mark [stock, accepted line]
test=7 frame=choice-a width=1280 picture=phase-61-choice-a-1280.png
- the sentence "You can keep posting while you read the new rules." is its own line under the prompt and above the topic list; no "Topics" heading and no "Create topic" button beside it [stock]
test=7 frame=choice-a width=390 picture=phase-61-choice-a-390.png
- same: the sentence under the prompt, above the topic cards; no "Topics" heading, "Create Topic" in the side column above the strip [stock]
test=8 frame=refused width=1280 picture=phase-61-refused-1280.png
- Drupal's own 403 page on the page's own address, sentence "You are not authorized to access this page." as drawn; heading reads "Access denied" in lower case, drawn "Access Denied" [stock]
test=8 frame=refused width=390 picture=phase-61-refused-390.png
- same 403 page; heading "Access denied" in lower case [stock]
test=8 frame=hidden width=1280 picture=phase-61-hidden-1280.png
- "Page not found" in lower case where drawn "Page Not Found"; signed-out header shows Sign up and Log in; no group or rules name shown [stock]
test=8 frame=hidden width=390 picture=phase-61-hidden-390.png
- "Page not found" heading is covered by the signed-out header's second row; no group or rules name shown [stock]
test=9 frame=first width=1280 picture=phase-61-first-1280.png
# the rules sit in one white card; the title Say Hello is decided
same
test=9 frame=first width=390 picture=phase-61-first-390.png
# the rules sit in one white card; the title Say Hello is decided
same
test=9 frame=accepted width=1280 picture=phase-61-accepted-1280.png
# the rules sit in one white card; after accepting the welcome (Say Hello, its line and Open welcome discussion) is a card of its own below; the title Say Hello is decided
same
test=9 frame=accepted width=390 picture=phase-61-accepted-390.png
# the rules sit in one white card; after accepting the welcome (Say Hello, its line and Open welcome discussion) is a card of its own below; the title Say Hello is decided
same
test=10 frame=publish width=1280 picture=phase-61-publish-1280.png
- one card headed "New rules" holds the four fields; no second card edge and no empty band under it (10a fixed); "How the group agreed" first (decided agreement line); the sentence sits after the fields above Publish rules and Cancel
- the Rules box is about 106 px high, drawn 210 px (10b: the note's one stock line for the Rules box; does not decide this test) [stock]
- about 20 px more empty space under the last hint at the card's bottom than drawn [stock, spacing]
test=10 frame=publish width=390 picture=phase-61-publish-390.png
- same one card and order as at 1280; Rules box shorter than drawn (10b, stock line) [stock]
- about 20 px more empty space at the card's bottom than drawn [stock, spacing]
test=11 frame=first width=1280 picture=phase-61-first-1280.png
# Published line prints small and muted
- about 30 px more empty space under Accept rules in the rules card than drawn [stock, spacing]
test=11 frame=first width=390 picture=phase-61-first-390.png
# Published line small and muted
- about 40 px more empty space under Accept rules than drawn [stock, spacing]
test=11 frame=accepted width=1280 picture=phase-61-accepted-1280.png
# Published line and "You can read your acceptance here. Organisers can read the group's list." print small and muted
- about 30 px more empty space under the Published line and under Open welcome discussion than drawn [stock, spacing]
test=11 frame=accepted width=390 picture=phase-61-accepted-390.png
# both small lines small and muted
- extra space at the bottom of both cards [stock, spacing]
test=11 frame=list width=1280 picture=phase-61-list-1280.png
# "Scroll sideways if needed to see rules and dates." prints small and muted, clear of the Back to rules button
same
test=11 frame=list width=390 picture=phase-61-list-390.png
# same small muted line, clear of the button
same
test=12 frame=accepted width=1280 picture=phase-61-accepted-1280.png
# "You accepted Shared care — first." name in bold
same
test=12 frame=accepted width=390 picture=phase-61-accepted-390.png
# name in bold
same
test=12 frame=changed width=1280 picture=phase-61-changed-1280.png
# "Please read and accept Walk rules: changed." name in bold, earlier name plain as drawn
same
test=12 frame=changed width=390 picture=phase-61-changed-390.png
# name in bold
same
test=12 frame=choice-a width=1280 picture=phase-61-choice-a-1280.png
# prompt name in bold
same
test=12 frame=choice-a width=390 picture=phase-61-choice-a-390.png
# prompt name in bold
same
test=13 frame=list width=390 picture=phase-61-list-390.png
# each cell keeps one line and the table scrolls sideways (the third column is cut at the edge)
same
test=14 frame=first width=1280 picture=phase-61-first-1280.png
- the rules' name prints at stock's card title 16 px (was 32 px), drawn 18 px [stock, size]
- "Your acceptance" prints about 24 px, drawn 18 px [gate]
test=14 frame=first width=390 picture=phase-61-first-390.png
- the rules' name at 16 px, drawn 18 px [stock, size]
- "Your acceptance" about 24 px, drawn 18 px [gate]
test=14 frame=accepted width=1280 picture=phase-61-accepted-1280.png
- the rules' name and "Say Hello" at 16 px, drawn 18 px [stock, size]
- "Your acceptance" about 24 px, drawn 18 px [gate]
test=14 frame=accepted width=390 picture=phase-61-accepted-390.png
- the rules' name and "Say Hello" at 16 px [stock, size]
- "Your acceptance" about 24 px [gate]
test=14 frame=changed width=1280 picture=phase-61-changed-1280.png
- the rules' name at 16 px [stock, size]
- "What changed" prints about 24 px, drawn 16 px bold [gate]
- "Your acceptance" about 24 px, drawn 18 px [gate]
test=14 frame=changed width=390 picture=phase-61-changed-390.png
- the rules' name at 16 px [stock, size]
- "What changed" about 24 px, drawn 16 px bold [gate]
- "Your acceptance" about 24 px [gate]
test=15 frame=changed width=390 picture=phase-61-changed-390.png
- "Group Rules" starts about 20 px further in than the cards' left edge (text at 34 px, cards at 14 px), drawn aligned [stock, plan 20 line]
test=15 frame=publish width=390 picture=phase-61-publish-390.png
- "Publish Group Rules" starts about 20 px further in than the card [stock, plan 20 line]
test=15 frame=list width=390 picture=phase-61-list-390.png
- "Rules Acceptance" starts about 20 px further in than the text and table below it [stock, plan 20 line]
test=16 frame=first width=390 picture=phase-61-first-390.png
- the strip shows two clipped rows (Stream, About over Topics, Decisions) with no tab marked and Rules out of view, drawn one row with Rules marked [gate]
- in this picture the hero title is also larger on three lines and "Group Rules" sits flush with the card, unlike every other 390 picture; the funds-off driver takes it by narrowing a page loaded at 1280 [note for the todo]
test=16 frame=unchecked width=390 picture=phase-61-unchecked-390.png
- same two clipped rows, Rules out of view, no tab marked [gate]
test=16 frame=accepted width=390 picture=phase-61-accepted-390.png
- same two clipped rows, Rules out of view, no tab marked [gate]
test=16 tabstrip=stream-resized picture=phase-61-tabstrip-stream-resized-390.png
# one row, Stream marked and in view, Rules not in view (it is a stock tab page, no Rules tab needed in view)
same
test=16 tabstrip=stream-phone picture=phase-61-tabstrip-stream-phone-390.png
# one row, Stream marked and in view
same
test=16 tabstrip=events-resized picture=phase-61-tabstrip-events-resized-390.png
# one row, Events marked and in view
same
test=16 tabstrip=events-phone picture=phase-61-tabstrip-events-phone-390.png
# one row, Events marked and in view
same
test=16 tabstrip=rules-resized picture=phase-61-tabstrip-rules-resized-390.png
# one row, Rules marked and in view; cut 6a26f29 page, so the rules' name still prints large (not read for this test)
same
test=16 tabstrip=rules-phone picture=phase-61-tabstrip-rules-phone-390.png
# one row, Rules marked and in view; cut 6a26f29 page (not read for this test)
same

# first-seen lines (no test, old-note line or sorting line names them, over the threshold above):
# none
# STOP lines (private data of a members-only group, a person reaching someone who should not see it, a payment, a page that does not open or lacks the control a person needs): none. The hidden pictures show no group or rules name; the refused pictures show Drupal's own 403 on the page's own address; the funds-on sign-in picture shows Email me a sign-in link and Manager sign-in.
```

## Task 2: classes, todos, rows, note, UAT

Commit `a695b2eef` (docs(61-22)): `61-UAT.md`, `.planning/LAUNCH-GATE.md` and the two todo files. The note lives outside the repository.

### The built note's difference lines (23) and last line

Last line: `differences=23 decided=7 stock=13 lane=0 other=1 todo=2` (the verify counts it from the lines).

| # | Frames | Kind | What |
|---|--------|------|------|
| 1 | choice-a | decided (D-03) | choice (b) not built |
| 2 | publish, first, changed | decided (D-05) | the agreement line |
| 3 | first, accepted | decided (D-24) | the welcome keeps "Say Hello" |
| 4 | first | decided (D-24) | stock's join message left as it is |
| 5 | choice-a | decided (D-21) | another route sees the prompt |
| 6 | choice-a, changed | decided (D-08a) | "Please read and accept {name}." |
| 7 | first, unchecked, accepted, changed | decided (D-24) | rules text as plain paragraphs |
| 8 | seven frames | stock | group header (group--hero.html.twig) |
| 9 | seven frames | stock | the strip's own tabs (social_group.links.task.yml, layout--sky.css) |
| 10 | four frames | stock | message boxes (status-messages.html.twig) |
| 11 | six frames | stock | side column merged card at 1280 (page--sky.html.twig, cards--sky.css, layout--sky.css) |
| 12 | first, accepted, changed | stock | "Your acceptance" card above the strip on a phone (layout--sky.css, layout.css) |
| 13 | choice-a | stock | no Topics heading, Create Topic in the side column (two block configs) |
| 14 | choice-a | stock | topics view and its filter and cards; the drawing's own welcome card folded in (views.view.group_topics.yml) |
| 15 | publish | stock | the Rules box 106 px against 210 px (textarea.html.twig, form-controls.css): the one Rules box line; 10b adds no second line |
| 16 | refused | stock | "Access denied" in lower case (system.routing.yml) |
| 17 | hidden | stock | "Page not found" and the signed-out header (system.routing.yml, navbar.css) |
| 18 | list | stock | the table's look (base.css) |
| 19 | changed, publish, list at 390 | stock | heading 20 px further in than the cards (page-title.html.twig, base.css): test 15, new line from plan 20's record |
| 20 | five frames | stock | card title 16 px against 18 px, and 20 to 30 px more space under a card's last line (cards.css, container.html.twig, form-elements.css): new line, the spacing example the plan names |
| 21 | first, accepted, changed | launch-gate | "What changed" and "Your acceptance" at about 24 px |
| 22 | first, unchecked, accepted (390) | launch-gate | funds-off phone tab strip, two clipped rows |
| 23 | signin-on | another lane's: money lead's todo | hidden Sign in control named in the card |

Every stock line names its stock path and ends with a "For the owner's look:" sentence; the sorting section by the journey lead is kept as it was, and a short closing paragraph follows it. No message was sent to anyone.

### Each test's result in 61-UAT.md

| Test | Result | Note |
|------|--------|------|
| 1 | pass | cut 639228d7f |
| 2 | pass | indent at 390 is test 15 |
| 3 | pass | |
| 4 | stock cannot give | pictures first-1280, first-390 (unchanged) |
| 5 | pass | |
| 6 | pass | label bold in stock's box is the accepted stock line |
| 7 | stock cannot give | pictures choice-a |
| 8 | stock cannot give | pictures refused (the hidden page is stock too) |
| 9 | pass | |
| 10 | pass | card edge fixed (10a); the Rules box height (10b) stays the note's one stock line and did not decide the test; the card's bottom space is a stock line |
| 11 | pass | small muted lines |
| 12 | pass | bold name in accepted, changed and prompt messages |
| 13 | pass | one line per cell, sideways scroll |
| 14 | launch-gate | the rules' name and the welcome title are stock card titles; "What changed" and "Your acceptance" still about 24 px |
| 15 | stock cannot give | pictures changed-390, publish-390, list-390; stock files page-title.html.twig lines 20-24, base.css lines 1011-1014 and 1636-1645 |
| 16 | launch-gate | funds-off phone pictures still clip |

Summary block: `total: 16`, `passed: 10`, `issues: 0`, `stock_cannot_give: 4`, `launch_gate: 2`, `pending: 0`, `skipped: 0`, `blocked: 0`. Frontmatter `status: complete`, `updated: 2026-11-30T15:56:44Z`, source extended with the three new summaries; each gap's `status:` follows its test.

### Launch-gate items (each with its todo file and LAUNCH-GATE row)

1. Test 14 (P3): `.planning/todos/pending/2026-11-30-card-titles-at-the-stock-card-title-size-launch-gate.md`. Plan 20 tried only a heading-size class on "Your acceptance" and none on "What changed"; the stock card-title class that fixed the rules' name was not tried on the two, so by the lane-built rule it is a look difference we could still close; the two-round limit parks it. Partial work: commit 15a4e92 (the rules' name and the welcome title).
2. Test 16 (P2, minor): `.planning/todos/pending/2026-11-30-the-tab-strip-on-a-phone-on-a-site-without-funds-launch-gate.md`. Plan 20's conclusion was `not-reproduced`, so there is no stock or driver label to give; the three funds-off phone pictures of this cut still show two clipped rows, and the six tab strip pictures and the fresh-kind phone pictures do not. The todo records one fact: the three clipped pictures come from the funds-off driver, which narrows a page loaded at 1280 (`fundsoff-walk.mjs` sets the viewport to 390 just before the picture) and in them the hero title and the page heading also differ from every other phone picture. It does not stop a person (the member is already on the rules page with its button). Partial work: none.

Both rows sit at the end of `.planning/LAUNCH-GATE.md`, under "Other launch-gate items", with `not rated (look only, the drawing compare's second round)` and `before real communities; the two-round limit on look fixes`.

### The other lane's line, apart

Money lead's todo `2026-11-29-wallet-unavailable-line-names-a-hidden-sign-in-button.md`: the funds-on sign-in card says "Use Sign in instead." while no Sign in control shows (`phase-61-signin-on-1280.png`, `-390.png`). Counted as `other=1`; not touched.

## Failing checks

None. Both automated verifies exit 0; the read record holds no stop line; no test keeps the result issue.

## Decisions Made

- The first-seen threshold was written at the head of the read record and applied to every picture: a change in what a line says, a control's kind, a block's place, or a size or space over about 10 px. The side card's two-line hint pitch (about 26 px against about 20 px at 1280) is under it and is not listed; if the journey lead wants it listed it is a P3 launch-gate item.
- Test 14 was not passed on the strength of its two named elements: the other two headings the old note named were still different, so it is launch-gate.
- The extra space at a card's bottom and the card title's 16 px against 18 px were put into one stock line, citing the card block padding and the form-group margin that every container gets (`container.html.twig` adds `form-group` to the actions wrapper and every container).

## Deviations from Plan

None - plan executed as written. One judgement to flag: the spacing line is classed stock by the plan's own example, but I did not measure which of the three stock rules gives which part of the extra space; the line cites all three.

## Known Stubs

None.

## Threat Flags

None. T-61-50: every class carries its evidence (stock paths, the seven decisions, the one other-lane line, two launch-gate todo files with rows); no stop was hidden.

## State updates

`state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.record-session` and every other STATE step were skipped (concurrent phases lane rule); STATE.md and state.json were not touched. ROADMAP progress is updated through `roadmap update-plan-progress` only. Stop point: plan 22 complete; plan 10 may start (UAT has no open result, note ends `lane=0 other=1 todo=2`).

## Self-Check: PASSED

Found: `test-results/p61/closed-list-read.txt`, the 28 pictures, the rewritten note, the two todo files, `61-UAT.md` (status complete, no `result: issue`); commit a695b2eef is in HEAD's history; `git status --porcelain -- html recipes tests docker scripts` is empty; no site was started, so no container, volume or network was made.
