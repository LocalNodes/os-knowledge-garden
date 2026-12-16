# Phase 22 accessibility evidence: keyboard, reflow and screen-reader proxy (22-30)

**What this file is.** It's the record of the keyboard, zoom and screen-reader checks for every Phase 22 screen state (S1 to S8). UI-SPEC Part 5 asked for a recorded keyboard pass and a VoiceOver pass by a person. Tom is out of all verification loops (orchestrator, 2026-11-07), so this file holds automated evidence instead:
- a keyboard-only Playwright run;
- axe at 200% zoom and at 320 px wide;
- a screen-reader proxy that records the accessibility tree and every live announcement.

**What it can't tell you.** A script can't hear verbosity, pronunciation or the timing of speech the way a person does. It also can't say whether a screen reader really speaks a polite message twice. Where that matters, the finding says so. The unaided first-time-user check is carried to Phase 24's outside-organizer judge (ROADMAP Phase 24, "Carried in").

## Where and how it ran

- **Site:** the throwaway DDEV project `fresh3-a11y` on desktop-dev, `http://fresh3-a11y.ddev.site:33000`. It was fresh-installed on 2026-11-07 at 09:18 UTC (`drush si social`, `drush en localnodes_platform`, `drush cr`), with no Gemini key: `printenv GEMINI_API_KEY` is empty.
- **Code:** fresh3-work `main`, fetched into the lane's own branch `a11y-2230` and checked out there, plus its local settings.php database lines. The lane makes no commits. While specs and fixes were being written, working copies were copied in; every result below comes from a checkout of a commit:
  - the recorded run at ec91ce8;
  - the last confirmation run at 90221b6.
- **Seeds:** 22-28's (`seed.php`, `seed-status.php`, `seed-source-box.php`, `seed-refresh.php`).
  - "A11y Garden" is group 1, with `a11y-steward` as group manager and `a11y-member` as a plain member.
  - "A11y Status Garden" is group 2; "A11y Empty Garden" is group 3.
  - The site name was set to "Riverbend Commons" for readable page titles. Local `drush si` leaves it as "Drush Site-Install"; production sets `DRUPAL_SITE_NAME`.
- **Browser:** Playwright 1.63.0 with its own Chromium, `LN_BROWSER_CHANNEL=chromium`, one worker, headless, 1280 × 900. Reduced motion was on, so focus rings are read after their transition.
- **No live AI.** S7 and S8 run on the canned bodies recorded by 22-28 (RQ-01, RQ-02), plus a no-answer body built from `CitedAnswer::NO_ANSWER_GROUP`. 22-28's guard (`helpers/ai-guard.ts`) runs after every test and fails on any AI request the route didn't answer. **Gemini requests spent by this plan: 0.**
- **Commands** (from the lane's root):

```
LN_BASE_URL=http://fresh3-a11y.ddev.site:33000 LN_BROWSER_CHANNEL=chromium \
  npx --no-install playwright test -c tests/a11y/playwright.config.ts keyboard.spec.ts reflow.spec.ts sr-proxy.spec.ts
# with trace and video for every test:
LN_RECORD=1 … (same)
```

## Results

| Spec | What it checks | Result |
|------|----------------|--------|
| `keyboard.spec.ts` | 22 states (Tab order, Shift+Tab, no trap, focus shown, focus not hidden) and 8 behaviour tests | 30 of 30 passed (KB-08's test is a normal test now) |
| `reflow.spec.ts` | 22 states × (200% zoom, 320 px): axe 0 serious / 0 critical, no sideways scroll | 44 of 44 passed |
| `sr-proxy.spec.ts` | 22 tree snapshots and announcement logs, plus 5 flow tests | 27 of 27 passed |
| `import-run.spec.ts` | the recorded import run (22-WALKTHROUGH.md) | 1 of 1 passed (17 steps) |
| `titles.spec.ts` | every Phase 22 page title (`<title>` and h1) in Title Case | 6 of 6 passed |

### Run totals

- **Last results run**, 2026-11-07 from 12:52:53Z to 12:56:30Z, on a lane checkout of fresh3-work `main` at 00b55bb (after the Codex recheck fixes): **142 passed, 0 failed, 112 skipped**. The JSON and YAML files here come from this run.
  - The skips are the other persona's half of each two-project spec.
  - One test is an expected failure and counts as passed: socialblue's login page (22-11).
  - Per spec:
    - keyboard 30
    - reflow 44
    - sr-proxy 27
    - titles 6
    - upload 9
    - web 6
    - overview 6
    - chat 5
    - status 3
    - source-box 2
    - batch 1
    - import-run 1
    - smoke 2
- **Last recorded run** (`LN_RECORD=1`, a trace and video for every test) at b130de8, 12:45:04Z to 12:50:47Z: the same totals. Only the import run's wait for the answer changed after it.
- **Left out:** Phase 21's `treasury.spec.ts` and `treasury-member.spec.ts`, which that lane added to the shared config. Their seed needs Phase 21 module code that this site doesn't have.
- **Kernel, `--group phase22 html/modules/custom/localnodes_import`** at b130de8 (no PHP change since): **OK (268 tests, 6177 assertions)**.
- **Before each fix batch:**
  - `22-30-FIXBATCH-RED.txt` (rulings and Codex review): 21 Playwright and 11 Kernel failures;
  - `22-30-RECHECK-RED.txt` (Codex recheck): 5 Playwright and 5 Kernel failures.
- **Copy rules:** `node scripts/check_copy_rules.mjs` reports 61 files, 281 strings, 0 findings.

### Every state

"Tab stops" counts only Phase 22's own page: pre-existing Open Social parts are counted separately and left out of the checks (KB-04, KB-05). "Hidden" is a stop that was off screen or covered when it had focus. A stop under the open AI assistant panel is listed apart: Escape closes the panel without moving focus, which is SC 2.4.11's allowance for content the person opened (KB-07).

| State | Tab stops | Order = DOM | Shift+Tab = reverse | No trap | Focus shown | Hidden | Under open chat | Pre-existing stops left out | axe 200% serious/critical | axe 320 px serious/critical | Sideways scroll |
|-------|-----------|-------------|---------------------|---------|-------------|--------|-----------------|-----------------------------|---------------------------|-----------------------------|-----------------|
| S1-empty | 21 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S1-populated | 75 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S2-empty | 18 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S2-filled | 21 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S2-error | 20 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S2-uploading | 17 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S2-stopped | 13 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S3-empty | 17 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S3-error | 24 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S4-in-progress | 1 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S4-report | 13 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S4-refresh | 13 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S5-lists | 78 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S5-paged | 27 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S6-web | 26 | yes | yes | yes | all | 0 | 0 | 189 | 0/0 | 0/0 | none |
| S6-file | 26 | yes | yes | yes | all | 0 | 0 | 189 | 0/0 | 0/0 | none |
| S7-closed | 71 | yes | yes | yes | all | 0 | 0 | 195 | 0/0 | 0/0 | none |
| S7-open | 75 | yes | yes | yes | all | 0 | 9 | 195 | 0/0 | 0/0 | none |
| S7-answered | 78 | yes | yes | yes | all | 0 | 9 | 195 | 0/0 | 0/0 | none |
| S7-no-answer | 75 | yes | yes | yes | all | 0 | 9 | 195 | 0/0 | 0/0 | none |
| S8-loading | 17 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |
| S8-loaded | 22 | yes | yes | yes | all | 0 | 0 | 0 | 0/0 | 0/0 | none |

S4-in-progress has 1 stop because the batch page only has "Skip to main content" and the bar, which isn't focusable. That's expected.

### Behaviour checks (keyboard)

- **S2 error summary:** it has focus after the submit. "Choose at least one file to import." moves focus to `#edit-files`, and "Confirm you have the right…" moves it to `#edit-rights-confirmed`. Record: `a11y/focus-S2-error-links.json`.
- **S3 error summary:** the same for "Paste at least one page address." (to `#edit-addresses`) and the rights line. Record: `a11y/focus-S3-error-links.json`.
- **Refresh page:** focus starts on "Keep current version". Enter goes back to the report the person came from (KB-06). Record: `a11y/focus-S4-refresh-return.json`.
- **S7, a new answer:** shown from its start, not scrolled to its end (Codex CX-35, 7f07481); `chat.spec.ts` checks the answer's first line is in view.
- **S7 chat:**
  - Enter on "AI assistant" opens the panel. Tab reaches the question box, Shift+Tab gets back to the header, and Enter closes the panel with focus still on the header.
  - Escape in the question box closes the panel and returns focus to the header.
  - Escape on the page closes the panel without moving focus (KB-07).
  - Record: `a11y/focus-S7-launcher.json`.
- **S1 entry from the group page:** Tab reaches the Import tab, which is now a visible tab (KB-08, fixed).
- **Group tab overflow:**
  - Tab reaches "More group pages", and Enter opens the list (aria-expanded true).
  - The next Tab goes into the list, whose links are `rgb(85, 85, 85)`. axe on the open tab bar finds 0 serious and 0 critical issues (`a11y/axe-group-tabs-overflow-open.json`).
  - Escape closes the list and focus is back on the button.
  - Record: `a11y/focus-group-tabs.json`.

### Screen-reader proxy checks

Every state has its tree snapshot (`a11y/sr-<state>.yml`) and its announcement log (`a11y/sr-<state>-announcements.json`). On top of those:
- **Error summary, announced once per submit:** focus moves to it once per submit (2 submits give 2), with the name "Fix these to continue". It's never also a live region. Records: `sr-S2-error-announcements.json`, `sr-S2-error-two-submits.json`, `sr-S3-error-announcements.json`.
- **Choosing files (S2):** "3 files chosen. 2 can be imported." is announced once (SR-07, fixed), through S2's own polite region.
- **Upload progress (S2, Q3):** six files at 1.5 s each.
  - The first count, "Uploading 1 of 6", is heard once, when focus moves to the summary.
  - Then "Uploading 4 of 6" is announced 5 s later, and the final "Uploading 6 of 6. Starting the import" when the uploads end (4,209 ms after that).
  - Never a percentage. The summary isn't a live region any more, so nothing is said twice.
  - Record: `sr-S2-upload-progress.json`.
- **Run progress (S4):** finished items were announced 5,000 ms apart ("1 of 6: Shared kitchen guidelines", then "5 of 6: Workshop signup sheet"). The run ends on the report page, titled "Import Finished | Riverbend Commons". The six progress steps were stood in for, one a second, in the batch's own format, so the throttle had something to hold back; the real batch then finished the run. Record: `sr-S4-run-progress.json`.
- **Report table (S4, and the stopped run):** the headers are "File", "Result" and "What you can do", in `<thead>`, and every row has one cell per header.
- **Citations (S7, S8):** every marker's name is "Source n: ‹title›". The Sources list is an `<ol>` after the answer.
- **The answer (S7):** announced once, politely, through `#drupal-live-announce` (SR-01, fixed). The no-answer copy is announced once too.
- **The overview (S8):** "Writing an overview of the results" is announced once, outside the busy panel. Then, 1,992 ms later in the test, "AI overview. Written by AI from pages you can see. Check the sources." is announced once (SR-02, fixed). Nothing was held back by aria-busy. Record: `sr-S8-loading-then-loaded.json`.
- **External links (S6):** both Source box links carry "(opens another site)", in the name (the address) or the description (the licence) (SR-05).
- **Stale alert (S1, S5):** it's in the page when it loads and is never re-announced. "Refresh search status" with pages still waiting announces nothing (S5 rule). Record: `sr-S5-refresh.json`.

## Findings and what happened to each

Fixes are on fresh3-work `main`. Each one has its own commit and was rerun in its screen's spec.

| ID | Screen | Rule | What the run found | Disposition |
|----|--------|------|--------------------|-------------|
| KB-01 | S2 | Part 3 primary action rule; WCAG 2.4.3 | "Stop uploading", "Retry upload" and the spinner were on screen and in the Tab order before any upload. socialbase's `.btn { display: block }` beat the browser's `[hidden]` rule | fixed in 7831874 |
| KB-02 | S6, S7, S8 (every page with the chat) | Part 5 focus visible; WCAG 2.4.3, 2.4.7 | The collapsed AI assistant panel sits below the window, yet its message list, question box and Send button stayed in the Tab order and the accessibility tree: 3 invisible stops on every page | fixed in 4c07631 (the panel is `inert` while collapsed) |
| KB-03 | S1, S5, S6 (Shift+Tab); S7 (Tab) | Part 5 "never hidden behind sticky or floating elements"; SC 2.4.11 | Controls scrolled into view landed under socialblue's fixed 50 px top bar, or under the floating AI assistant bar | fixed in 35fbd49 (`scroll-padding-top` 66 px; `scroll-padding-bottom` = the chat clearance on pages with the chat) |
| KB-04 | S6, S7 (pages with a post or comment form) | WCAG 2.4.3, 2.4.7 | Open Social's emoji picker (social_emoji) sits off screen but keeps 189 Tab stops. A keyboard user crosses them to get past the comment or post form. It isn't Phase 22's, and the Source box comes before it | deferred (Q4, orchestrator 2026-11-07): a follow-up, not fixed here; logged in deferred-items.md and in the Open Social issue facts (make it `inert` while closed) |
| KB-05 | S7 (group stream) | WCAG 4.1.2 | socialblue's stream teaser image links are `aria-hidden="true"` but focusable, with an empty box (3 on the stream) | answered 2026-11-07: pre-existing socialblue; logged in deferred-items.md |
| KB-06 | S4 refresh page | Part 3 "Confirmation"; Copywriting Contract "Keep current version (default, initial focus)" | The plan's task text said focus starts on the heading and "Keep current version" returns to the Topic. As built, focus starts on "Keep current version", and it returns to the report the person opened it from, with focus at the top of that page | answered 2026-11-07: UI-SPEC's rules are met (safe action gets initial focus; Escape cancels); the plan's wording differs from the contract, so no change |
| KB-07 | S7 | Part 3 "focus returns to what opened it"; SC 2.4.11 | Escape did nothing. While the panel was open, 8 stream controls that Tab reached were under it, with no way to uncover them without moving focus | fixed in 4c07631 (Escape closes the panel; from inside it, focus goes to the header) |
| KB-08 | S1 entry (every group page, 900 px and wider) | Part 2 "Group-scoped screens are Group local tasks (tabs)"; WCAG 2.1.1, 1.4.3 | socialblue's tab bar keeps the tabs that fit and moves the rest behind a `<span class="caret">` that only a mouse click opens. It has no role, no name and no Tab stop. For an organizer that's "Import", "Membership requests" and "Invitations", so the keyboard can't reach Import from the group page. The list's links, once open, are #9b9b9b on white (about 2.8:1). The walkthrough found it too (WK-01) | fixed in 19f304c (Q1 = C, orchestrator 2026-11-07): Import's tab weight is 55, so it's a visible tab from 900 px wide; the arrow holds a real button, "More group pages", with aria-expanded, and Escape closes the list and refocuses it; the list's links are palette A's `#555555` (7.46:1). `keyboard.spec.ts`'s test is a normal passing test now, and three more pin the button, the colour and Import at 900 and 1280 px |
| SR-01 | S7 | Part 5 "Status changes … announced through one polite region" | DeepChat adds answers with no live region, so neither the answer nor the no-answer copy was announced | fixed in 6c216ba (each new AI message goes through `Drupal.announce()`) |
| SR-02 | S8 | Part 3 "Loading (under 1 s)": "a visually hidden live message says what's loading" | "Writing an overview of the results" wasn't live, and it sat inside the `aria-busy` panel, which holds announcements back. The finished overview wasn't announced either | fixed in e44d330 (both go through `Drupal.announce()`, outside the panel); the wording is kept (Q2, orchestrator 2026-11-07) |
| SR-03 | S2 | S2 "the only live announcement (every file, not every percent)"; the plan's "at most once every 5 s" | The upload summary is announced once per file. In the test that's every 1.5 s, and with small files it could be several a second | fixed in ff56ccd (Q3, orchestrator 2026-11-07): at most one announcement every 5 s (the latest count), then the final count, as on S4; UI-SPEC S2 edited (a7b29e9) |
| SR-04 | S2 | S2 focus rule plus the live summary | On submit, focus moves to the summary, which is also the live region with the same text. A screen reader may say "Uploading 1 of 2" twice | fixed in ff56ccd: the summary isn't a live region any more, so the first count is heard once, on focus; later counts come through the screen's one polite region |
| SR-05 | S6 | S6 fixes the licence link's name ("Creative Commons Attribution-ShareAlike 4.0 license"); Part 5 external links | On the licence deed link, "(opens another site)" is the description, not part of the name. The plan's check said "in the name" | answered 2026-11-07: both rules are met; screen readers read the description after the name. Moving it into the name would change S6's fixed copy |
| SR-06 | Header, every page | WCAG 4.1.2 | socialblue's account-header dropdown buttons ("New Content", "Notifications", the account menu) say `aria-expanded="true"` while closed. It shows in every `sr-*.yml` | answered 2026-11-07: pre-existing socialblue, not a Phase 22 screen; logged in deferred-items.md |
| SR-07 | S2 | Part 5 status changes | After the file dialog, focus stays on "Choose files", and nothing said how many files were chosen or that some can't be imported | fixed in 9b2facd; since ff56ccd the count goes through S2's own polite region, the same one as the upload progress |

Unchanged from 22-28: socialblue's login page still has its one serious `listitem` finding (main nav, 22-11). It isn't a Phase 22 screen, and `smoke.spec.ts` keeps it as an expected failure.

## The orchestrator's rulings (2026-11-07)

The five questions this file raised were ruled on the same day, and everything is done:
- **Q1 = C (both).** The button, Import's tab weight and the AA colour (KB-08). The facts go to the Open Social WCAG issue (FOR-TOM #2): see deferred-items.md, "Open Social WCAG issue: facts".
- **Q2: keep** S8's "AI overview. Written by AI from pages you can see. Check the sources."
- **Q3:** S2 is throttled like S4, at most one announcement every 5 s plus the final count. UI-SPEC S2 is edited to match (SR-03, SR-04).
- **Q4: follow-up only.** Making the emoji picker inert is logged in deferred-items.md and in the Open Social issue facts (KB-04).
- **Q5:** for a site that blocks automatic imports, S3 shows S4's existing "This site blocks automatic imports…" sentence (22-WALKTHROUGH.md, WK-05).

One more ruling, from Tom on 2026-11-07: page titles are in Title Case (UI-SPEC Part 6). Every Phase 22 page title changed; the list is in 22-WALKTHROUGH.md, "Page titles that changed", and `titles.spec.ts` pins each one.

## Files

All under `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/`:
- `focus-<state>.json`: the forward and backward stops for each state, with the focus style change and anything covering each one. The behaviour records are `focus-S2-error-links.json`, `focus-S3-error-links.json`, `focus-S4-refresh-return.json` and `focus-S7-launcher.json`.
- `axe-<screen>-<state>-zoom200.json`, `axe-<screen>-<state>-320.json` and `reflow-<state>.json`.
- `sr-<state>.yml` and `sr-<state>-announcements.json`, plus the flow records `sr-S2-error-two-submits.json`, `sr-S2-upload-progress.json`, `sr-S4-run-progress.json`, `sr-S5-refresh.json` and `sr-S8-loading-then-loaded.json`.
- `recordings-manifest.txt`: size and SHA-256 of every trace and video from the recorded run. They're kept on desktop-dev under `/home/dev/Code/localnodes/fresh3-a11y-recordings-2230/` (315 MB, too big for git): one trace per test (235) and one video per page (138), including one per keyboard state.
