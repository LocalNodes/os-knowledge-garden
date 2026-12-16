# Phase 22 walkthrough: recorded import run and two-model review (22-30 Task 4)

**What this file is.** D-05 asked for an unaided walkthrough: a person who didn't build the screens completes the import with no help, and writes down what confused them. Tom is out of all verification loops (orchestrator, 2026-11-07). In its place, a script does the walkthrough's goal using only what's on the screen, and the recording is judged by two models against the criteria a human tester would use. Every finding is fixed or answered.

**Unaided first-time-user check: carried to Phase 24 (outside organizer), not done here.** A model reading a recording is weaker evidence than a first-time person: it can't hesitate, give up or misread for real. Phase 24's outside-organizer judge does the unaided run (ROADMAP Phase 24, "Carried in").

## The goal, as the organizer gets it

> Bring your group's documents in: the files in that folder, and these five wiki pages. Then ask the group's assistant one of the DEMO-SCRIPT questions.

- The folder is `html/modules/custom/localnodes_import/tests/fixtures/import/files/`: 25 files, including a spreadsheet, two broken PDFs, a scanned PDF and a duplicate.
- The five pages are on the P2P Foundation Wiki: Bioregionalism, Cosmo-Localization, Cosmo-Localism, Commons_Transition and Commons-Based_Peer_Production.
- The question is DEMO-SCRIPT's first rehearsal question (RQ-01): "What does bioregionalism organize life around?"

## How it ran

- **Script:** `tests/a11y/import-run.spec.ts` (last change 62b9eb3).
  - It runs as the organizer `a11y-steward` in a new, empty group, "Riverbend Tool Library", made by `tests/a11y/seed-walkthrough.php`.
  - Every control is found by its visible label or role. The only exception is socialblue's tab-bar arrow, which has no label (finding WK-01).
  - Each step saves a window screenshot (what a person sees), a full-page screenshot, the page's visible text and a line in `steps.json`. Trace and video are always on.
- **Site:** the throwaway DDEV project `fresh3-a11y` on desktop-dev, fresh-installed on 2026-11-07 with no AI key. The site name was set to "Riverbend Commons".
- **Two recordings:**
  - `a11y/walkthrough-before-fixes/` (2026-11-07 10:44Z, lane code from the working tree after the keyboard and screen-reader fixes) is the one the Claude review below was written from. It still shows WK-03, WK-04, WK-06, WK-07 and WK-08.
  - `a11y/walkthrough/` was first recorded at 90221b6, which is what Codex reviewed. It was re-recorded at 62b9eb3, after the rulings and the Codex fixes, for Codex's recheck ("Changed since the Codex review").
- **AI: canned**, as in the rest of the suite. The site has no key and nothing is indexed, so the chat answer and the overview are the recorded RQ-01/RQ-02 answers from the eval site. 22-28's guard confirmed no request went live. Gemini requests: 0.
- **Live web fetches:** the five wiki pages were fetched by the site itself (not AI). The wiki blocks automatic requests from servers, so each is expected to fail with "This site blocks automatic imports…" (D-23).

## Step completion

The recording for Codex is the latest, on a checkout of fresh3-work `main` at 00b55bb, with every fix in. It has 18 steps. Codex reviewed 19 steps at 90221b6, then rechecked 17 steps at 62b9eb3.

| Step | Screen | What the script did | Done |
|------|--------|---------------------|------|
| 1 | group | Opened the new group "Riverbend Tool Library" as its organizer. "Import" is among the visible tabs | yes |
| 2 | S1 | Opened the "Import" tab | yes |
| 3 | S2 | Chose "Upload files". The form starts "Importing into Riverbend Tool Library" | yes |
| 4 | S2 | Chose all 25 files with "Choose files": "25 files chosen. 24 can be imported." | yes |
| 5 | S2 | Ticked the rights box | yes |
| 6 | S4 | Pressed "Import 24 files"; the uploads finished and the import started | yes |
| 7 | S4 | While the import runs, the progress line names the last item done ("25 of 25: budget.xlsx") | yes |
| 8 | S4 | The import finished: "21 of 25 imported.", then "25 files, including 1 that can't be imported." | yes |
| 9 | S1 | Pressed "Import more documents", back on the Import tab, with "Search status" and "Past imports" | yes |
| 10 | S3 | Chose "Import web pages". The form starts "Importing into Riverbend Tool Library" | yes |
| 11 | S3 | Pasted the five wiki addresses: "This site blocks automatic imports. Save these pages as PDFs and use Upload files." "Upload files" is now the primary action | yes |
| 12 | S3 | Ticked the rights box | yes |
| 13 | S4 | Pressed "Import 5 pages" (still possible, as a default button); the import started | yes |
| 14 | S4 | The web import finished: "0 of 5 imported." Each row says the site blocks automatic imports and links "Upload files" (D-23). There's no "View imported pages" | yes |
| 15 | S6 | Opened an imported page from the files report (the scanned PDF) and found its Source box, with the no-text note | yes |
| 16 | S7 | Opened "AI assistant" on the group's page | yes |
| 17 | S7 | Asked RQ-01 and got an answer with numbered sources, shown from its start; then closed the assistant (Escape) | yes |
| 18 | S8 | Extra, not part of the goal: searched for "bioregionalism" and saw the AI overview | yes |

The goal was completed, and every control was found by its visible label or role.

## Changed since the Codex review

Codex reviewed the 90221b6 recording, after the first fixes. Below is everything that changed after that, so Codex can recheck those rows. Step numbers in the new recording: old step 1 is new step 1, old steps 2 and 3 (finding Import behind the arrow) are gone, and old step N is new step N − 2 from old step 4 on.

| What changed | Screens | New steps (old) | Commits | Codex rows to recheck |
|--------------|---------|-----------------|---------|-----------------------|
| Import is a visible tab from 900 px wide. The overflow arrow is a "More group pages" button (aria-expanded; Escape closes it). The list's links are `#555555` (Q1) | group page, S1 | 1-2 (1-4) | 19f304c | CX-01, CX-02 |
| Every page title is in Title Case (Tom); see "Page titles that changed" below | S1, S2, S3, S4 | 2-13 (4-15) | 3719ed7 | none (new rule) |
| Past imports dates are relative under 24 hours (Codex 8) | S1, S5 | 8 (10) | ec84dfc | CX-06 |
| S2 progress is announced at most every 5 s, then the final count (Q3). Not visible in screenshots; see 22-A11Y-MANUAL.md | S2 | 5-6 (7-8) | ff56ccd | none (screen-reader change) |
| S3 defaults to "Group members only" (Codex 1) | S3 | 9-11 (11-13) | 651e940 | CX-13 |
| S3, a site that blocks automatic imports: S4's "This site blocks automatic imports…" sentence instead of the no-licence warning (Q5) | S3 | 10-11 (12-13) | 651e940 | CX-16 |
| S3's Source box preview is labelled "Preview of the first page", with no "Formatting was converted" and no "Imported ‹date›" (Codex 2) | S3 | 10-11 (12-13) | 651e940 | CX-17, CX-18 |
| The progress page hint: "Keep this tab open until the import finishes." | S4 | 6, 12 (8, 14) | 7167dbe | CX-22 |
| The catching-up line counts only waiting pages ("0 of 20", not "0 of 21") (Codex 5) | S4 | 7 (9) | 3719ed7 | CX-23 |
| "Not searchable" has the exclamation icon, not the clock (Codex 5) | S4 | 7 (9) | 3719ed7 | CX-25 |
| No "View imported pages" after 0 imported (Codex 3) | S4 | 13 (15) | 3719ed7 | CX-27 |
| "Import more" became "Import more documents" (Codex 7) | S4 | 7, 13 (9, 15) | 3719ed7 | CX-28 |
| The progress line "‹i› of ‹N›: ‹name›" was verified, not changed (Codex 7) | S4 | 6, 12 (8, 14) | n/a (batch.spec.ts) | CX-21 |
| A page with no readable text carries the note in its Source box (Codex 4) | S6 | 14 (16) | 651e940 | CX-31 |
| The assistant is closed with Escape after the question (a script step, not a product change) | S7 | 16 (18) | 62b9eb3 (spec) | none |
| The closed launcher is narrower and no longer covers the overview's Sources links (Codex 6) | S8 | 17 (19) | 2af91d8, 62b9eb3 | CX-38 |

## Changed since the Codex recheck

The Codex recheck (d65194e) looked at the 62b9eb3 recording, which had 17 steps. Below is N-01 and the rows fixed after it, with their steps in the new 18-step recording.
- Steps 1 to 6 are the same in both recordings.
- Step 7 is new.
- From old step 7 on, old step N is new step N + 1.

| What changed | Screen | New steps (recheck's) | Commits | Codex rows |
|--------------|--------|-----------------------|---------|------------|
| A blocked site's warning is worded as what will happen ("This site blocks automatic imports. Save these pages as PDFs and use Upload files."). With every address blocked, "Upload files" is the primary action and "Import 5 pages" a default button | S3 | 11-13 (10-12) | 60b6143 | N-01 |
| "Importing into ‹group name›" at the top of the form | S2, S3 | 3-5, 10-12 (3-5, 9-11) | 60b6143 | CX-04, CX-07 |
| The intro no longer promises every item becomes searchable | S1 | 2, 9 (2, 8) | 4ae0ec5 | CX-05 |
| A site that couldn't be read gets "We couldn't find reuse terms on this site"; "doesn't say its pages can be reused" is only for a site that was read. Not in the recording, because the wiki blocks rather than fails; both branches are in ImportWebPagesFormTest | S3 | none | 60b6143 | CX-16 |
| One later progress state is recorded: "25 of 25: budget.xlsx" | S4 | 7 (new) | a9c14e4 (script) | CX-21 |
| The report explains its count: "25 files, including 1 that can't be imported." | S4 | 8 (7) | 48306af | CX-20 |
| A new answer is shown from its start, not its end | S7 | 17 (16) | 7f07481, 00b55bb (script waits for it) | CX-35 |

N-02 (S6, an imported page's own title in sentence case) is answered, not changed: Title Case covers our page titles, not titles members give their own documents.

## Recordings

The full list of traces and videos, with sizes and SHA-256, is in `a11y/recordings-manifest.txt`. Paths are relative to `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/`:
- **Committed:**
  - `a11y/walkthrough/steps.json`: the step list, with URLs, page titles and h1s;
  - `a11y/walkthrough/step-NN-<screen>-window.png`, `step-NN-<screen>.png` and `step-NN-<screen>.txt`: window shot, full-page shot and visible text for each step;
  - `a11y/walkthrough/import-run.webm`: the video of the whole run;
  - `a11y/walkthrough-before-fixes/`: the 10:44Z run's full-page shots, visible text and `steps.json`. The window shots and the video were added to the script later.
- **Kept on desktop-dev** (too big for git), under `/home/dev/Code/localnodes/fresh3-a11y-recordings-2230/`:
  - the import run's Playwright trace (`import-run/trace.zip`);
  - a trace and video for every keyboard, reflow and screen-reader-proxy test.

Read the window shots for what a person sees. A full-page shot draws the closed "AI assistant" panel at the bottom of the page: when its header shows "+", it's closed.

## Claude review

**Who wrote it.** This is the executor's own review (Claude, the session that built the run and the fixes), written from the 10:44Z recording's screenshots and visible text (`a11y/walkthrough-before-fixes/`), against the brief below. The step numbers are the same in both recordings. It isn't blind to the plan's reasoning; the plan asked for a separate Claude reviewer with no access to it. The orchestrator asked this session to write its own review and to run Codex itself, so Codex is the independent one.

**S1, the Import tab, and getting to it.**
- Getting there is the biggest hesitation in the run (step 2). The group page's tabs read "Stream, About, Events, Topics, Members, Manage members", with no "Import". Import is behind a small arrow at the end of the tab bar, with no label (steps 2 and 3). A first-time organizer told to "bring your documents in" has nothing on the group page that says how. Many would look in "Manage members" or the "+" menu, or give up. **WK-01** (the same cause as keyboard finding KB-08).
- Once there, S1 explains itself: "Bring in your group's documents", one sentence on what happens, two choice cards, and "Nothing imported yet" with links to both. "Topics" in the empty card is organizer-only help, which S1 allows.
- The h1 sits in the left column, apart from the cards. That's socialblue's layout for group sub-pages (Part 2: new screens never replace the shell), and it reads fine.
- A red box of PHP warnings ("Warning: file_get_contents(libraries/diff/dist/diff.min.js) …") shows on S1 and the group page (steps 4 and 18). To a first-timer it's alarming jargon. It comes from this test site, which shows developer warnings, and from a library file Open Social's mentions feature asks for that isn't installed. **WK-09**.

**S2, Upload files.**
- After choosing 25 files, the count line says "25 files chosen. 24 can be imported.", and the spreadsheet row explains itself ("Spreadsheets and slides can't be imported yet. Save it as a PDF, then add it again.").
- The browser's own "No file chosen" next to "Choose Files" contradicted the count (step 6, before the fix). **WK-03**.
- The spreadsheet row's "×" (remove) drops onto its own line under the reason, so it looks detached from the file. **WK-15**, low.
- With 25 files the page is about 3,000 px tall, and "Import 24 files" is far below the list. UI-SPEC chose no inner scroller ("overflow" row), so it scrolls. **WK-19**, low.
- "Type of page" offers Blog, Content, Dialog, News and Reference. "Dialog" and "Content" may puzzle a first-timer, but these are the site's own topic types (D-26), and the default "Reference" is a safe choice. **WK-20**, low.
- Rights checkbox, licence and credit fields: clear, with help text.

**S3, Import web pages.**
- The address box showed about 2½ lines, so five pasted addresses were mostly hidden (step 12, before the fix; UI-SPEC says 8 rows). **WK-04**.
- Before the fix, the licence lines didn't update when the addresses changed; only pressing "Check licences" did. **WK-02**.
- For the P2P wiki, the screen says "This site doesn't say its pages can be reused. Only import them if you have permission." But the wiki is CC BY-SA. The site couldn't read the licence because the wiki blocks automatic requests. The organizer is pointed at licences and permission, then every page fails with "This site blocks automatic imports" (step 15). The first message names the wrong problem, and the Source box preview shows the bare host name "wiki.p2pfoundation.net" for the same reason. **WK-05**.

**S4, the run and the report.**
- Before the fix, the progress page showed "0 of 25" and a percentage but no visible bar, and its title sat against the window's edge (step 8). **WK-07**, **WK-08**.
- The files report explains itself:
  - the summary line "21 of 25 imported." comes first, then the counts;
  - problems come first, each with a plain reason and a next step ("We couldn't open this file. It may be damaged or password-protected. Remove the password or save a new copy, then upload it again.");
  - the scanned PDF is "Not searchable" with a clear reason.
- Before the fix, page titles broke inside words ("Compost Troubleshootin g"). **WK-06**.
- "Rainwater Barrel Guide: Already here. This file is already in the group." The organizer never imported it before: its identical copy, `copy-of-pdf-03.pdf`, was imported a moment earlier in the same run. They may wonder what it means. The link shows which page it is. **WK-10**, low.
- "Search is catching up. 0 of 21 new pages are searchable so far." stays at 0 here, because this test site adds nothing to search. **WK-11**, a test-site note.
- The web report is clear: each row says the site blocks automatic imports and links "Upload files" as the next step (D-23).

**S5, Search status** (step 10, on S1 after the import). "0 of 21 imported pages are searchable.", "20 waiting to be added to search", "1 has no readable text and can't be searched", both lists, and "Updated just now" with "Refresh search status". Clear, with no jargon. The zero is the test site (WK-11).

**S6, the Source box** (step 16). "Source: uploaded file scanned-notice.pdf" and "Imported 7 November 2026" are clear. The page itself has no text, because it's the scanned PDF the report flagged; the Source box and the file are all there is.

**S7, the chat** (steps 17 and 18).
- "AI assistant" is always visible, and the first message says what it answers from and that it can be wrong.
- The answer has [1] markers and a "Sources" list. The answer cites "Bioregionalism", which isn't in this group: it's the canned answer from the eval site (a test-site note).
- The open panel covers part of the stream, and Escape now closes it (KB-07).
- The stream shows "21 documents added to this group" (D-24).

**S8, the AI overview** (step 19). The header and the line "Written by AI from pages you can see. Check the sources." are clear. Next to it, "No results found." contradicts the overview, because nothing is indexed on this test site and the overview is canned (a test-site note).

**Jargon seen:** only the PHP warnings (WK-09). No "node", "index", "batch", "entity", "Solr" or "embedding" appears in any Phase 22 screen's text. The report's "Already here" and "Not searchable" badges follow the copy table.

## Codex review (orchestrator, 22-30-CODEX-REVIEW.md, 101660c)

The orchestrator ran Codex (`codex exec`, read-only and blind) on `a11y/walkthrough/` as recorded after the first fixes (the 90221b6 run).
- **Verdict:** nothing blocks the goal. There are about 40 "slows it down" or cosmetic rows.
- **Where they are:** every row is answered below, in "Codex's findings and dispositions". Codex's verdict on this file's own rows is in the "Codex" column of the findings table.
- **What Codex was given**, for the record:
- the brief below, as written;
- in fresh3-work at the commit that adds this file, under `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/`:
  - `a11y/walkthrough/steps.json`;
  - `a11y/walkthrough/step-01-group-window.png` … `step-19-S8-window.png` (plus the full-page `step-NN-*.png` if wanted);
  - `a11y/walkthrough/step-01-group.txt` … `step-19-S8.txt`;
  - `a11y/walkthrough/import-run.webm`;
  - for the copy rules only: `22-UI-SPEC.md` Part 6 ("Copy rules") and the "Copywriting Contract" section.
- Don't give it this file's Claude review or 22-30-PLAN.md, so its review stays independent.

Then add its verdict per finding to the "Codex" column below, add any new findings it raises, and answer or fix those too (Task 5: a finding only one reviewer raised is still answered).

### The brief (the same for both reviewers)

> You're reviewing a recorded first visit to a community website's document importer. The person is a group organizer using it for the first time. They were given only this goal: "Bring your group's documents in: the files in that folder, and these five wiki pages. Then ask the group's assistant one of the DEMO-SCRIPT questions." They had no instructions about the screens.
>
> You have, for each step, a screenshot of the browser window, the page's visible text and a one-line note of what was done (steps.json), plus a video.
>
> Judge it as a human tester would (D-05):
> - Do the screens explain themselves?
> - Is there jargon (technical or system words a first-time organizer wouldn't know)?
> - List every point where a first-time organizer would hesitate, have to guess, or be confused.
>
> Also check the screens' words against the copy rules attached (UI-SPEC Part 6 and the Copywriting Contract). Examples: plain second person, sentence case, buttons that say verb plus noun and never "Submit" or "OK", error messages that say what happened and what to do next, counts written "18 of 21", and no assumption that the community is a place.
>
> Group what you find by screen:
> - S1, the group's Import tab and getting to it;
> - S2, Upload files;
> - S3, Import web pages;
> - S4, the import's progress and report;
> - S5, "Search status";
> - S6, the "Source" box on an imported page;
> - S7, the AI assistant's answer;
> - S8, the AI overview on the search page.
>
> For each finding give the step number, a short quote of the on-screen text, what a first-timer would do or think, and how serious it is (blocks the goal, slows it down, or cosmetic).
>
> Test-setup facts, which are not product problems:
> - This is a local test site with no AI key. The assistant's answer and the overview are recordings from another test site, so their sources ("Bioregionalism", "Cosmo-Localization") aren't in this group, and search shows "No results found." because nothing is indexed.
> - The red box of PHP warnings is the test site showing developer warnings.
> - Nothing is added to search on this test site, so "0 of 21 … searchable" stays at 0.
> - The wiki blocks automatic imports on purpose; the product is expected to say so.
> - In the full-page screenshots, the closed "AI assistant" panel is drawn at the bottom of the page; the window screenshots show what a person sees.

## Findings and dispositions

"Claude" is this file's review. "Codex" is the orchestrator's blind Codex review: it reviewed the recording after the first fixes, so what those fixed it couldn't see. Keyboard and screen-reader findings (KB-, SR-) are in 22-A11Y-MANUAL.md. The rows here are the walkthrough's, plus the two keyboard findings it overlaps with.

| ID | Screen | Rule it touches | Finding | Claude | Codex | Disposition |
|----|--------|-----------------|---------|--------|-------|-------------|
| WK-01 | S1 (getting there) | Part 2 "Group-scoped screens are Group local tasks (tabs)"; D-07 | "Import" isn't among the group's visible tabs. It's behind an unlabelled arrow, can't be reached by keyboard (KB-08), and once the list opens its links are pale grey (#9b9b9b, about 2.8:1) | raised | agrees (CX-01, CX-02) | fixed in 19f304c (Q1 = C) |
| WK-02 | S3 | S3 field 3 "Lines update as addresses are entered (JavaScript)" and field 5 (preview) | With JavaScript, the licence lines and the Source box preview didn't update until "Check licences" was pressed | raised | not seen (fixed before its run) | fixed in 28c6ebe |
| WK-03 | S2 | S2 "Chosen count"; Part 6 voice | The browser's "No file chosen" sat next to "25 files chosen. 24 can be imported." | raised | not seen (fixed before its run) | fixed in 0e71c63 |
| WK-04 | S3 | S3 field 1 "Textarea, 8 rows" | The address box showed 2 rows; five pasted addresses were mostly hidden | raised | partly: the box still wraps long addresses (CX-14) | fixed in 0e71c63; CX-14 answered below |
| WK-05 | S3 | D-25a/c; Part 6 error formula ("what happened, then what to do next") | For a site that blocks automatic requests, S3 says the site doesn't say its pages can be reused (the wrong problem), then every page fails with "blocks automatic imports" | raised | agrees (CX-16) | fixed in 651e940 (Q5): blocked sites get S4's sentence on S3 |
| WK-06 | S4 report | S4 "Titles"; Part 5 reflow | Page titles broke inside words ("Troubleshootin g") | raised | not seen (fixed before its run) | fixed in 78eadbe |
| WK-07 | S4 progress | Part 3 "Progress (determinate): bar plus visible text"; S4 | No visible bar, only "0 of 25" or a percentage | raised | not seen (fixed before its run) | fixed in 8a849ba and d4ad9b1 (the bar starts empty) |
| WK-08 | S4 progress | Part 2 shell | The page title sat against the window's left edge | raised | not seen (fixed before its run) | fixed in 8a849ba |
| WK-09 | S1, group page | Part 6 "Never a stack trace, error code or system word" | A red box of PHP warnings about `libraries/diff/dist/diff.min.js` | raised | excluded (test setup, per the brief) | answered 2026-11-07: test-site error display (production hides warnings); the missing file is Open Social's social_mentions library, pre-existing; logged in deferred-items.md |
| WK-10 | S4 report | Copywriting Contract "Already here: file" (D-15) | "This file is already in the group." for a file whose identical copy was imported moments earlier in the same run | raised | agrees (CX-24) | answered 2026-11-07: the copy is accurate (the linked page is now in the group) and is the contract's; left for Phase 24's judge to confirm with a person |
| WK-11 | S4, S5 | S5 | "0 of 21 … searchable" stays at 0 | raised | excluded (test setup, per the brief) | answered 2026-11-07: test-site note (nothing is indexed on fresh3-a11y); covered live by 22-26 |
| WK-15 | S2 | Part 4 "Per-item report row" | On a refused row, the remove "×" drops onto its own line under the reason | raised | not raised | answered 2026-11-07: cosmetic; the button keeps its name ("Remove budget.xlsx"); left for the next S2 visual pass |
| WK-19 | S2 | UI Considerations "overflow" (no inner scroller) | With 25 files the primary button is about 3,000 px down | raised | agrees (CX-08) | answered 2026-11-07: UI-SPEC chose page scrolling over an inner scroller; no change |
| WK-20 | S2, S3 | D-26 | "Type of page" offers Blog, Content, Dialog, News, Reference; "Dialog" and "Content" may puzzle | raised | agrees (CX-09, CX-19) | answered 2026-11-07: these are the community's own topic types, and the default "Reference" is preselected; no change |
| KB-01 | S2 | Part 3 primary action rule | "Stop uploading" and "Retry upload" showed before any upload (seen in the keyboard run; already fixed when this run recorded) | raised (keyboard run) | not seen (fixed before its run) | fixed in 7831874 |
| KB-07 | S7 | Part 3; SC 2.4.11 | The open chat panel covers part of the stream; Escape didn't close it | raised (keyboard run) | not raised | fixed in 4c07631 |

**Q5 (WK-05), ruled 2026-11-07: accepted (option B).** For a site that answers with a bot check, S3 now shows S4's existing sentence. Fixed in 651e940, with a Kernel test (FixtureWeb challenge) and a live web.spec test (P2P).

### Codex's findings and dispositions

Every row of 22-30-CODEX-REVIEW.md, in its order. "Steps" are Codex's: the step numbers of the recording it reviewed. In the new recording, steps 2 and 3 are gone (see "Changed since the Codex review"). "Claude" says whether this file's review raised it too.

| ID | Screen | Codex steps | Codex finding (short) | Claude | Disposition |
|----|--------|-------------|-----------------------|--------|-------------|
| CX-01 | S1 | 1-3 | Import is hidden behind a small, unlabelled arrow | raised (WK-01) | fixed in 19f304c: Import is a visible tab from 900 px, and the arrow is a "More group pages" button |
| CX-02 | S1 | 3 | The open list's "Import" is pale grey and looks disabled | not raised | fixed in 19f304c: `#9b9b9b` (2.8:1) is now palette A's `#555555` (7.46:1) |
| CX-03 | S1 | 1-4 | "Flexible group", "Stream", "Topics" are unexplained | not raised | deferred: Open Social's own type and content names, site-wide (deferred-items.md) |
| CX-04 | S1, S2, S3 | 4, 10, 5-7 | The import screens don't name the group, so with several groups the organizer can't check where things go | not raised | fixed in 60b6143 (Codex recheck): "Importing into ‹group name›" at the top of S2 and S3 |
| CX-05 | S1 | 4, 10 | "Each one becomes its own page that members can search" overpromises (scanned files, the search delay) | not raised | fixed in 4ae0ec5 (Codex recheck): "Each one becomes its own page in the group, and most are ready for search and the group's AI assistant within a few minutes." |
| CX-06 | S1 | 10 | Past imports shows an absolute time for an import made moments ago | not raised | fixed in ec84dfc: relative under 24 hours, the full time in the `<time>`'s name |
| CX-07 | S2 | 5-7 | The form doesn't name the destination group | not raised | fixed in 60b6143, with CX-04 |
| CX-08 | S2 | 6-7 | The long file list pushes the rest of the form several screens away | raised (WK-19) | follow-up (deferred-items, e23d3e4) |
| CX-09 | S2 | 5, 7 | "Type of page": the help doesn't say what the types mean ("Content", "Dialog") | raised (WK-20) | answered 2026-11-07 (Codex said "your call"): these are the community's own topic types (D-26), so their meaning is site configuration. Reference is preselected, and the help says what the type is used for. Per-type descriptions go to the 22.1 copy work |
| CX-10 | S2 | 5, 7 | The licence example "CC BY 4.0" is an unexplained abbreviation | not raised | answered 2026-11-07 (your call): the label says "(if you know it)", so an organizer with internal documents leaves it blank, which is fine. The example is the form people will copy |
| CX-11 | S2 | 7 | "Credit" isn't labelled optional | not raised | answered 2026-11-07: it's the contract's label. Required fields carry the asterisk (as "Type of page" does) and Credit has none |
| CX-12 | S2 | 5-6 | The native "Choose Files" button is in title case | not raised | deferred: the browser's own words, and the native input is kept on purpose (D-11) (deferred-items.md) |
| CX-13 | S3 | 11-12 | S3 defaults to Public while S2 defaults to Group members only | not raised | fixed in 651e940: S3 defaults to Group members only (orchestrator: the more private default wins) |
| CX-14 | S3 | 12 | The narrow address box wraps long addresses | partly (WK-04) | follow-up (deferred-items, e23d3e4); 8 rows since 0e71c63 |
| CX-15 | S3 | 11-13 | "Check licences" stays after the check ran, without explanation | not raised | follow-up (deferred-items, e23d3e4) |
| CX-16 | S3 | 12-13 | "This site doesn't say its pages can be reused" doesn't separate "no permission" from "couldn't read it" | raised (WK-05) | fixed in 651e940 (blocked sites) and 60b6143 (Codex recheck): a site that couldn't be read gets "We couldn't find reuse terms on this site"; "doesn't say its pages can be reused" is kept for a site that was read and states no open licence; both branches are in ImportWebPagesFormTest |
| CX-17 | S3 | 12-13 | The preview says "Formatting was converted" and "Imported ‹date›" before importing | not raised | fixed in 651e940: no past-tense lines in the preview |
| CX-18 | S3 | 13 | The Source box shows only the first page and isn't labelled a preview | not raised | fixed in 651e940: labelled "Preview of the first page" |
| CX-19 | S3 | 11-13 | "Type of page" again | raised (WK-20) | answered with CX-09 |
| CX-20 | S4 | 7-9 | The count changes: "Import 24 files", then "0 of 25", then "21 of 25" | not raised | fixed in 48306af (Codex recheck): "25 files, including 1 that can't be imported." under the summary |
| CX-21 | S4 | 8, 14 | The progress line lacks the item's name ("0 of 25") | not raised | verified, and recorded in the walkthrough (a9c14e4): step 7 shows a later progress state, "‹i› of ‹N›: ‹name›" |
| CX-22 | S4 | 8, 14 | "You can keep this tab open." doesn't say whether leaving is safe | not raised | fixed in 7167dbe: "Keep this tab open until the import finishes." (the batch runs from the page) |
| CX-23 | S4 | 9 | "The rest are usually ready" counts the scanned page too | not raised | fixed in 3719ed7: ‹M› leaves out pages with no readable text |
| CX-24 | S4 | 9 | "Already here" for a duplicate inside the same import isn't explained | raised (WK-10) | answered 2026-11-07 (your call): the row links the page that's now in the group, and the copy is the contract's (D-15). A same-run wording would be new copy; left for Phase 24's judge |
| CX-25 | S4 | 9 | The Not searchable badge's clock suggests a wait | not raised | fixed in 3719ed7: the exclamation icon |
| CX-26 | S4 | 9 | The next actions come after the whole table | not raised | follow-up (deferred-items, e23d3e4) |
| CX-27 | S4 | 15 | "View imported pages" after 0 imported | not raised | fixed in 3719ed7: not shown when the run made no page |
| CX-28 | S4 | 9, 15 | "Import more" has no noun | not raised | fixed in 3719ed7 ("Import more documents"); follow-up (deferred-items, e23d3e4) on saying where it goes |
| CX-29 | S5 | 10 | "20 waiting to be added to search" gives no expected wait | not raised | follow-up (deferred-items, e23d3e4) |
| CX-30 | S5 | 10 | S5 doesn't connect "searchable" to the assistant | not raised | follow-up (deferred-items, e23d3e4) |
| CX-31 | S6 | 16 | A not-searchable page doesn't carry the report's warning | not raised | fixed in 651e940: the Source box carries the reason |
| CX-32 | S6 | 16 | The same file shows in the Source box and in the Files card | not raised | answered 2026-11-07: the Source box is the attribution (D-14), and the Files card is Open Social's attachment display. Deferred with the Open Social items |
| CX-33 | S6 | 16 | "REFERENCE", "Follow content", "Group" are system words; REFERENCE breaks sentence case | not raised | deferred: Open Social's own (deferred-items.md) |
| CX-34 | S7 | 18 | The assistant doesn't name the group or its scope | not raised | follow-up (deferred-items, e23d3e4) |
| CX-35 | S7 | 18 | The answer starts mid-sentence in the small panel | not raised | fixed in 7f07481 (Codex recheck): a new answer is shown from its start; chat.spec.ts checks the answer's first line is in view |
| CX-36 | S7 | 18 | The answer's wording is abstract | not raised | moved to 22.2 D-27 |
| CX-37 | S8 | 19 | The overview's wording is specialist | not raised | moved to 22.2 D-27 |
| CX-38 | S8 | 19 | The closed assistant bar covers the overview's Sources links | not raised | fixed in 2af91d8 and 62b9eb3: closed, the launcher is only the "AI assistant" header's width (227 px became about 180). A z-order lift was tried and dropped, because it stopped the launcher being clickable. overview.spec.ts checks, at 1280 and 320 px: the Sources links at first view, every link at the bottom edge, and that the launcher still opens |

### Codex recheck (orchestrator, 22-30-CODEX-RECHECK.md, d65194e)

Of the 15 rows rechecked, Codex marked 12 fixed and 3 partly fixed (CX-16, CX-21, CX-28), and found one new problem, N-01. The partly-fixed rows and N-01 are fixed now (above, and "Changed since the Codex recheck"). The orchestrator logged the follow-ups (CX-08, 14, 15, 26, 28, 29, 30, 34) in deferred-items.md with Codex's quotes (e23d3e4), and moved CX-36 and CX-37 to 22.2 as D-27.

| ID | Screen | Codex recheck finding | Disposition |
|----|--------|-----------------------|-------------|
| N-01 | S3 | The pre-import warning said "this page couldn't be brought in" while "Import 5 pages" was still offered | fixed in 60b6143: "This site blocks automatic imports. Save these pages as PDFs and use Upload files." With every address on a blocked site, "Upload files" is the primary action and the import button a default one (ImportWebPagesFormTest, web.spec.ts) |
| N-02 | S6 | An imported page's title ("Scanned notice") isn't in Title Case | answered 2026-11-07 (orchestrator): the Title Case rule covers our page titles, not the titles members give their own documents. An imported page keeps its document's title (D-16) |

## Page titles that changed (Title Case, Tom 2026-11-07)

UI-SPEC Part 6 now says page titles (the browser `<title>` and the main title) are in Title Case. Phase 22's page titles changed in 3719ed7. `tests/a11y/titles.spec.ts` pins each one; the record is `a11y/titles.json`.

| Screen | Route | Old title | New title |
|--------|-------|-----------|-----------|
| S1 | `/group/{group}/import` | Bring in your group's documents | Bring In Your Group's Documents |
| S2 | `/group/{group}/import/files` | Upload files | Upload Files |
| S3 | `/group/{group}/import/web` | Import web pages | Import Web Pages |
| S4 | `/batch` (the import's progress page) | Importing your files / Importing your web pages | Importing Your Files / Importing Your Web Pages |
| S4 | `/group/{group}/import/runs/{run}`, finished | Import finished | Import Finished |
| S4 | `/group/{group}/import/runs/{run}`, still running | Importing your files / Importing your web pages | Importing Your Files / Importing Your Web Pages |
| S4 | `/group/{group}/import/refresh/{topic}` | Refresh ‹page title› from its source? | Refresh ‹page title› from Its Source? |

Checked but not changed, because none of them is a page title:
- the "Import" tab, a single word (tabs stay sentence case);
- "Search status" and "Past imports" (in-page h2s on S1);
- `/group/{group}/import/status` (JSON, no page);
- S6 (the page's own title is its content's);
- S7 (no page of its own);
- S8 (Open Social's search page).

The copy-rules script has no sentence-case check, so it doesn't fight the rule. It still reports 0 findings, and its allowlist didn't change.

## What's carried

- **Unaided first-time-user check: carried to Phase 24 (outside organizer), not done here.**
- **Codex's recheck:** done (d65194e). The rows it left open are fixed (see "Changed since the Codex recheck").
- **Follow-ups logged by the orchestrator** in deferred-items.md (e23d3e4):
  - CX-08, 14, 15, 26 and 28;
  - CX-29, 30 and 34, which cover S5's wording and the assistant's scope;
  - CX-24, the same-run duplicate wording, stays answered.
- **Moved to 22.2 as D-27:** CX-36 and CX-37, the wording of the answers.
- **Open Social items:** deferred in deferred-items.md (CX-03, CX-12, CX-32, CX-33).
