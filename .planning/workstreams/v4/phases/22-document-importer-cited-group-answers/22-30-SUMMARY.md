---
phase: 22-document-importer-cited-group-answers
plan: 30
subsystem: accessibility-gate
tags: [a11y, keyboard, reflow, screen-reader-proxy, walkthrough, two-model-review, wcag22, d-05, des-01]
status: complete

requires:
  - phase: 22-28
    provides: "Playwright + axe harness, seeds, canned AI bodies and the no-live-AI guard"
  - phase: 22-27
    provides: "RQ-01/RQ-02 recorded answers (canned S7/S8 bodies)"
provides:
  - "tests/a11y/keyboard.spec.ts (22 states: Tab order = DOM, Shift+Tab reverse, no trap, focus shown, focus not hidden; 5 behaviour tests)"
  - "tests/a11y/reflow.spec.ts (axe at 200% zoom and 320 px for every state, no sideways scroll)"
  - "tests/a11y/sr-proxy.spec.ts + helpers/live-regions.ts (aria snapshot and announcement log per state; 5 flow tests)"
  - "tests/a11y/import-run.spec.ts + seed-walkthrough.php (the recorded import run)"
  - "tests/a11y/helpers/states.ts (every S1-S8 state reached by keyboard only) and helpers/keyboard.ts"
  - "LN_RECORD=1 (trace and video for every test) in playwright.config.ts"
  - "22-A11Y-MANUAL.md, 22-WALKTHROUGH.md, a11y/{focus,axe-*-zoom200,axe-*-320,reflow,sr}-*, a11y/walkthrough/, a11y/recordings-manifest.txt"
affects: [22-VERIFICATION, 24]

actuals:
  tokens: 37000    # chars/4 over the new specs, helpers, seed and the two records (130,662 chars) plus the product and config diffs (251 changed lines); result JSON/YAML and screenshots excluded
  tasks: 5
  commits: 23      # MEASURED: git rev-list --count 43f7da9..39552ff. 15 are this plan's (listed below, 22-30 in the subject); 8 are other lanes' commits on the same main
plan_head_before: 43f7da92ba1a3a813fee96fa40e435c5f6a31acb
plan_head_after: 39552ff5687d335ba897f429ca8740a687697254

tech-stack:
  added: []
  patterns:
    - "One state registry (helpers/states.ts) shared by the keyboard, reflow and screen-reader specs; every setup is keyboard-only (Space on 'Choose files' opens the file chooser)"
    - "Focus-visible check: the element's (and its parent's and label's) computed style when focused vs. unfocused, read after transitions finish, plus a hit test for 'not hidden'"
    - "Known pre-existing components (Open Social emoji picker, socialblue teaser links) are counted in the record but left out of the assertions"
    - "Screen-reader proxy: MutationObserver on live regions in the page and every shadow root (attachShadow patched), focus moves, page titles; entries survive page loads through an exposed binding"
    - "Status changes without a page load go through Drupal.announce(), the page's one polite region, never a region inside an aria-busy panel"
    - "A test for an undecided finding stays in the suite as test.fail(), so it flips the day it's fixed"

key-files:
  created:
    - tests/a11y/keyboard.spec.ts
    - tests/a11y/reflow.spec.ts
    - tests/a11y/sr-proxy.spec.ts
    - tests/a11y/import-run.spec.ts
    - tests/a11y/helpers/live-regions.ts
    - tests/a11y/helpers/keyboard.ts
    - tests/a11y/helpers/states.ts
    - tests/a11y/seed-walkthrough.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-A11Y-MANUAL.md
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-WALKTHROUGH.md
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/recordings-manifest.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/walkthrough/ (steps.json, 19 window and 19 full-page shots, 19 text files, import-run.webm)
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/walkthrough-before-fixes/
    - ".planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/{focus-*.json, axe-*-zoom200.json, axe-*-320.json, reflow-*.json, sr-*.yml, sr-*-announcements.json, sr-S*-*.json}"
  modified:
    - tests/a11y/playwright.config.ts
    - tests/a11y/fixtures/canned-ai.ts
    - tests/a11y/web.spec.ts
    - html/modules/custom/localnodes_import/css/import.css
    - html/modules/custom/localnodes_import/js/upload.js
    - html/modules/custom/localnodes_import/js/web.js
    - html/modules/custom/localnodes_import/localnodes_import.libraries.yml
    - html/modules/custom/localnodes_platform/css/ln-tokens.css
    - html/modules/custom/social_ai_indexing/js/deepchat-links.js
    - html/modules/custom/social_ai_indexing/js/ai-overview.js
    - html/modules/custom/social_ai_indexing/social_ai_indexing.libraries.yml
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md

key-decisions:
  - "Tom is out of every verification loop (orchestrator, 2026-11-07): automated keyboard, reflow and screen-reader-proxy evidence replaces his keyboard and VoiceOver pass, and a two-model review of a recorded run replaces his unaided walkthrough. The unaided first-time-user check is carried to Phase 24."
  - "Changes without a page load are announced through Drupal.announce(), the page's one polite region: the chat answer, the overview's loading and result, and the chosen-files count."
  - "Three findings need a product or UI-SPEC call and were not decided here: Q1 (the Import tab behind socialblue's mouse-only overflow arrow), Q3 (S2's per-file announcements vs. the plan's 5 s), Q5 (S3 on a site that blocks automatic requests). Two more are wording or follow-up questions: Q2 and Q4."
  - "The Claude review in 22-WALKTHROUGH.md is the executor's own (orchestrator's instruction), not a blind reviewer's; Codex, run by the orchestrator, is the independent one."

requirements-completed: []

duration: 2h
completed: 2026-11-07
---

# Phase 22 Plan 30: Keyboard, reflow and screen-reader evidence, and a reviewed import run

**Every S1 to S8 state was driven with the keyboard only:**
- every visible control is reached in document order, Shift+Tab walks back the same way, and there's no trap;
- every stop shows a focus ring and is never hidden.

**At 200% zoom and at 320 px:** 0 serious and 0 critical axe issues and no sideways scroll, across 44 runs.

**A screen-reader proxy logged what each state announces and checked it against UI-SPEC.** That found that chat answers, the overview and the chosen-files count were never announced; all three are fixed.

**A scripted, recorded import run reached the goal.** It also found:
- "Import" is hidden behind a mouse-only arrow (a product question);
- four visible defects, now fixed.

**13 findings were fixed, in 12 commits that name them. 12 are answered in writing, and 3 are left as questions for the orchestrator. The Codex review is pending (orchestrator), so ROADMAP 22-30 stays unticked.**

## Performance

- **Duration:** about 2 h (2026-11-07, 09:17 to about 11:15 UTC on desktop-dev, the write-up included).
- **Tasks:** 5 of 5. Task 4's Codex half is the orchestrator's, as instructed.
- **Commits (this plan, in order):**
  - 5f7d50e: the specs (test)
  - 7831874: KB-01
  - 4c07631: KB-02 and KB-07
  - 35fbd49: KB-03
  - 6c216ba: SR-01
  - e44d330: SR-02
  - 9b2facd: SR-07
  - 28c6ebe: WK-02, with a new web.spec test
  - 0e71c63: WK-03 and WK-04
  - 78eadbe: WK-06
  - 8a849ba: WK-07 and WK-08
  - ec91ce8: the import run (test)
  - d4ad9b1: WK-07 follow-up
  - 90221b6: import-run timing (test)
  - 39552ff: the records (docs)
- Pushed fast-forward to the desktop hub (`/home/dev/hub/fresh3.git`) after each batch; never to GitHub.

## Where it ran

- **desktop-dev, DDEV project `fresh3-a11y`** (`http://fresh3-a11y.ddev.site:33000`). It was brought from b68ab43 to fresh3-work `main` as instructed:
  - fetched `main` into `refs/remotes/work/main`;
  - moved the two untracked copies to `/home/dev/Code/localnodes/fresh3-a11y-aside-2230/`;
  - kept the lane's settings.php database and hash-salt lines and re-appended them after each checkout;
  - checked out `main` on the local branch `a11y-2230`.
- **Fresh install** at 09:18 UTC, 65 s: `drush si social --account-pass=admin -y`, `drush en localnodes_platform -y`, `drush cr`. That's 22-28's approach; `scripts/install.sh` wasn't used because it asks for a key. There's no key: `printenv GEMINI_API_KEY` is empty. No composer run was needed, because composer.json and composer.lock are unchanged since b68ab43.
- **Seeds and personas after seeding:**
  - group 1 "A11y Garden": a11y-steward (uid 2) is group manager, a11y-member (uid 3) a member;
  - group 2 "A11y Status Garden" and group 3 "A11y Empty Garden".
  - Walkthrough groups "Riverbend Tool Library" are created fresh on every run (groups 4 to 10).
  - The site name was set to "Riverbend Commons" (local `drush si` leaves "Drush Site-Install"; production sets `DRUPAL_SITE_NAME`).
- **Browser:** Playwright 1.63.0 with its own Chromium (`LN_BROWSER_CHANNEL=chromium`), one worker, headless. Node v24.21.0 from nvm. Only `npx --no-install` was used.
- **Load:** the 1-minute load average stayed between 1.2 and 3.8, so no pause was needed.
- **Not touched:** fresh3-desk, siwe-beta9, fresh3-p21, <server-ip>.

## Results

### The suite

| Spec | Tests (this plan's project halves) | Result, last run at 90221b6 |
|------|-----------------------------------|------------------------------|
| keyboard.spec.ts | 27 (22 states, 5 behaviour) | at 90221b6: 26 passed, 1 expected failure (KB-08, `test.fail()`); after 19f304c, KB-08 is a normal passing test (final run at 62b9eb3: 142 passed, 0 failed) |
| reflow.spec.ts | 44 (22 states × 2 views) | 44 passed |
| sr-proxy.spec.ts | 27 (22 states, 5 flows) | 27 passed |
| import-run.spec.ts | 1 | 1 passed (19 of 19 steps) |
| Earlier specs: batch, chat, overview, smoke, source-box, status, upload, web | 29 | 29 passed; smoke's login axe is still the 22-11 expected failure; web gained WK-02's test |

- **Whole suite at 90221b6** (11:02:56Z to 11:06:25Z): **128 passed, 0 failed, 107 skipped.** The skips are the other persona's halves.
- **Recorded run** (`LN_RECORD=1`, trace and video for every test) at ec91ce8, 10:53:35Z to 10:58:50Z: the same totals.
- **Gemini requests spent: 0.** The 22-28 guard ran after every S7 and S8 test, and its guard-proof test passed in both runs.

### Must-haves

| Truth | Status | Evidence |
|-------|--------|----------|
| Keyboard-only run over every S1-S8 state, with trace and video: Tab reaches every control in section order with visible focus, no trap; the refresh page's focus start and return | **met, with one recorded gap.** The plan's refresh-page wording differs from UI-SPEC (KB-06, answered): focus starts on "Keep current version", per the Copywriting Contract. Getting into S1 from the group page failed by keyboard (KB-08, Q1); fixed in 19f304c (Import is a visible tab from 900 px, "More group pages" is a real button), and KB-08's test now passes | `a11y/focus-*.json`; traces and videos for each state in `/home/dev/Code/localnodes/fresh3-a11y-recordings-2230/` (`a11y/recordings-manifest.txt`) |
| axe 0 serious / 0 critical at 200% and 320 px for every state, no sideways scroll | **met** (44 of 44) | `a11y/axe-*-zoom200.json`, `a11y/axe-*-320.json`, `a11y/reflow-*.json` |
| Screen-reader proxy: tree snapshot and live-region text per state, checked (error once, progress at most every 5 s, "Source n", report headers) | **met.** Error summary once per submit; S4 progress 5,000 ms apart; markers "Source n: title"; headers in `<thead>`. S2's per-file upload announcements follow UI-SPEC S2 rather than the plan's 5 s (Q3) | `a11y/sr-*.yml`, `a11y/sr-*-announcements.json`, the flow records |
| Recorded import run reviewed by two independent models, every finding listed with both verdicts | **met.** The Claude review is the executor's own; Codex's blind review is 101660c. Each Claude row has Codex's verdict, and all 38 Codex rows are answered (CX-01 to CX-38). Codex's recheck of the changed rows is the orchestrator's | `22-WALKTHROUGH.md`, `22-30-CODEX-REVIEW.md`, `a11y/walkthrough/` |
| Every finding from Tasks 1-4 fixed (commit named) or answered | **met for this session's findings.** 13 fixed, 12 answered, 3 left as questions for the orchestrator (Q1, Q3, Q5), plus 2 follow-up questions (Q2, Q4). Codex's findings get answered when they come in | `22-A11Y-MANUAL.md`, `22-WALKTHROUGH.md` |

### Findings, in short

The full tables, with rules and screens, are in the two records.

- **Fixed (13):**
  - KB-01: S2 "Stop uploading" and "Retry upload" were visible before any upload.
  - KB-02: the collapsed chat panel kept 3 hidden Tab stops on every page.
  - KB-03: focus scrolled under the fixed top bar and the floating chat bar.
  - KB-07: Escape now closes the chat.
  - SR-01: chat answers weren't announced.
  - SR-02: the S8 loading and result weren't announced.
  - SR-07: the S2 chosen count wasn't announced.
  - WK-02: S3 licence lines didn't update on change. The JS called `execute()`, which posts no form values; a new web.spec test went red, then green.
  - WK-03: "No file chosen".
  - WK-04: the address box showed 2 rows instead of 8.
  - WK-06: titles broke mid-word.
  - WK-07 (two commits): the batch bar was invisible, then full at 0.
  - WK-08: the batch title sat at the window edge.
- **Answered (12):**
  - KB-04, KB-05, SR-06 and WK-09: pre-existing Open Social or socialblue; logged in deferred-items.md.
  - KB-06: the plan's wording vs. UI-SPEC.
  - SR-04: a possible double announcement; needs a person, Phase 24.
  - SR-05: "(opens another site)" is the description, as S6 fixes the name.
  - WK-10, WK-11, WK-15, WK-19, WK-20: low or test-site notes.
- **Questions for the orchestrator (5: Q1, Q3 and Q5 hold undecided findings; Q2 and Q4 follow up on a fixed and an answered one):**
  - **Q1** (KB-08/WK-01, the hidden Import tab; recommend: a real button for the overflow arrow, with new copy, and Import moved among the visible tabs);
  - **Q2** (S8 result wording; recommend keeping the header and disclosure line);
  - **Q3** (S2 announcement rate; recommend S4's 5 s throttle, a UI-SPEC S2 edit);
  - **Q4** (emoji picker follow-up);
  - **Q5** (WK-05: S3 says "doesn't say its pages can be reused" when the site blocks us; recommend showing S4's existing "blocks automatic imports" sentence there).

## Deviations from Plan

### Ruled by the orchestrator

1. **[Orch ruling] Tom out of the loop.** The plan was revised on 2026-11-07, and this run follows the revision.
2. **[Orch ruling] The Claude review is the executor's own.** The plan wanted a separate Claude subagent with no access to the plan's reasoning. The orchestrator asked this session to write its own review and to run Codex itself. Both facts are stated in 22-WALKTHROUGH.md.
3. **[Orch ruling] Commits on `main`**, with explicit paths, pushed fast-forward to the desktop hub. The executor protocol's default-branch guard was not applied, because the orchestrator asked for commits on main. STATE.md, ROADMAP (22-30 stays `[ ]`) and REQUIREMENTS were not touched.
4. **[Orch ruling] Canned AI for S7** in the walkthrough. That's 22-28's guard; the eval site wasn't used. The DEMO-SCRIPT question is RQ-01, which matches the canned answer.

### Auto-fixed and found

5. **[Rule 2] Status changes announced** (SR-01, SR-02, SR-07): UI-SPEC Part 5 makes these correctness requirements, so they were fixed rather than asked about.
6. **[Rule 1] UI-SPEC bugs found by the run:** KB-01 to KB-03, KB-07 and WK-02 to WK-08 were fixed in the screens' code, with CSS from the tokens and no new copy.
7. **[Rule 3] Files beyond `files_modified`:**
   - `helpers/keyboard.ts`, `helpers/states.ts` and `seed-walkthrough.php`, to share states and get a fresh empty group;
   - `playwright.config.ts`, for the projects and `LN_RECORD`;
   - `fixtures/canned-ai.ts`, for the no-answer body from `CitedAnswer::NO_ANSWER_GROUP`;
   - `web.spec.ts`, for WK-02's test;
   - plus the fixed screens' files.
8. **Plan wording vs. UI-SPEC.** Where they differed, UI-SPEC won and the difference is recorded:
   - refresh focus (KB-06);
   - S2's announcement rate (Q3);
   - the licence link's name (SR-05).
9. **The plan's `--video on` CLI flag doesn't exist** in Playwright 1.63, so video and trace are switched on by `LN_RECORD=1` in the config. `import-run.spec.ts` always records.
10. **Lane note.** `RetrievalAccessCache.php` in the lane **wasn't identical** to main's, contrary to the brief. It was an older version, and it was moved aside, not deleted: `/home/dev/Code/localnodes/fresh3-a11y-aside-2230/Access/`. The untracked `config/sync/` in the lane was left as it was. During the run, working copies of the new files were copied into the lane. The recorded run and the last run were on clean checkouts of ec91ce8 and 90221b6 (plus settings.php).
11. **Harness bugs fixed along the way**, none in product code:
    - `blur()` keeps Chrome's focus start point, so the walk starts from a marker instead;
    - a locator wait on a missing chat header hung for 240 s;
    - parser-time insertions looked like announcements;
    - a full-page screenshot makes socialblue close its tab list.

## Gaps and limits

- **The Codex review is pending.** The orchestrator runs it with the brief and paths in 22-WALKTHROUGH.md ("Codex review: pending (orchestrator)"), fills the Codex column, and answers any new finding (Task 5). **ROADMAP 22-30 is left `[ ]` until then.**
- **Automated evidence is weaker than a person.** It can't hear speech, verbosity or timing; whether VoiceOver doubles "Uploading 1 of 2" (SR-04) is unknown. **Unaided first-time-user check: carried to Phase 24 (outside organizer).**
- **S7 and S8 ran on canned answers.** 22-28's follow-up live check (a real answer's markup) still stands; it's not part of this plan.
- **22-VALIDATION.md's 22-30 row** still says "Manual". Suggested edit for the orchestrator: "Automated: keyboard.spec, reflow.spec, sr-proxy.spec, import-run.spec + two-model review; unaided check carried to Phase 24".

## Known Stubs

None. The canned AI bodies are test fixtures by design and are named as such.

## Threat Flags

None. No new endpoints, routes, permissions or schema. The fixes are CSS, client-side JS and two library dependencies on `core/drupal.announce`. The recording holds only fictional fixtures and public P2P pages from local DDEV (T-22-83).

## Self-Check: PASSED

- Files present: keyboard.spec.ts, reflow.spec.ts, sr-proxy.spec.ts, import-run.spec.ts, helpers/live-regions.ts, 22-A11Y-MANUAL.md, 22-WALKTHROUGH.md, a11y/walkthrough/steps.json and a11y/walkthrough/import-run.webm.
- The 15 commits above are ancestors of 39552ff, which is on the hub.
- Verify commands:
  - Task 4: `grep -q 'Phase 24' … && grep -qE 'S[1-8]' …` passes.
  - Task 5: `! grep -nE '^\| .*\| (FAIL|OPEN) \|' 22-A11Y-MANUAL.md 22-WALKTHROUGH.md` passes, and the whole a11y suite is green (128 passed, 0 failed).

## Fix batch: the orchestrator's rulings, Title Case and the Codex review (2026-11-07, later the same day)

**What was asked:**
- the orchestrator's rulings on Q1 to Q5;
- Tom's Title Case rule for page titles;
- the blind Codex review (101660c), with eight must-fixes and every row answered.

All of it was done test-first: 21 Playwright and 11 Kernel failures were recorded before any fix (`22-30-FIXBATCH-RED.txt`).

### Commits (in order)

- adde6e2: the tests
- 19f304c: KB-08/Q1 (the Import tab, the "More group pages" button, the AA list colour)
- ff56ccd: Q3 (the S2 throttle)
- 651e940: Q5 and Codex 1, 2 and 4 (S3 blocked sites, the private default, the labelled preview; the S6 no-text note)
- 3719ed7: Title Case, and Codex 3, 5 and 7 (S4 report)
- ec84dfc: Codex 8 (Past imports relative times)
- 2af91d8: Codex 6
- 7167dbe: the S4 hint
- a7b29e9: the UI-SPEC edits
- e561f0e: Kernel test updates
- 27c2680: states and import run test updates. I committed it as e59bf4d; another lane then reset local `main` and re-made it as 27c2680 with the same diff.
- 62b9eb3: Codex 6 follow-up
- the docs commit with this section

All are pushed fast-forward to the desktop hub. The deferred-items.md additions (the Open Social WCAG issue facts and the Codex deferrals) were committed by another lane's 28978ba, which swept in my uncommitted text.

### Rulings, as done

- **Q1 = C:**
  - Import's tab weight is 55 (after Topics), so it's visible from 900 px;
  - socialblue's overflow caret holds a real "More group pages" button (aria-expanded; Tab goes into the list; Escape closes it and refocuses), with valid list roles;
  - the list's links are palette A's `#555555` (7.46:1, was 2.8:1);
  - the facts are logged for FOR-TOM #2;
  - KB-08's `test.fail()` is a normal passing test.
- **Q2:** S8's wording is kept.
- **Q3:**
  - S2 is announced at most every 5 s, then the final count, through its own polite region;
  - the summary isn't live any more, so SR-04's double is gone too;
  - UI-SPEC S2 is edited.
- **Q4:** a follow-up only, in deferred-items.md and the Open Social facts.
- **Q5:** blocked sites get S4's sentence on S3. There's a Kernel test (FixtureWeb challenge) and a live P2P web.spec test.
- **Title Case:** six titles changed on S1 to S4, in UI-SPEC Part 6, and are pinned by `titles.spec.ts`. The list (old, new, route, screen) is in 22-WALKTHROUGH.md, "Page titles that changed". The copy-rules script doesn't check case, so it doesn't fight the rule and its allowlist didn't change (0 findings).

### The Codex must-fixes

1. S3 defaults to Group members only.
2. S3's preview is labelled "Preview of the first page", with no past tense.
3. There's no "View imported pages" after 0 imported.
4. S6 carries the no-text note.
5. The catching-up ‹M› leaves out no-text pages, and "Not searchable" isn't a clock.
6. The closed launcher no longer covers the S8 Sources links, at 1280 and 320 px.
   - A z-order lift was tried first (2af91d8). The full run showed it stopped the launcher being clicked, so 62b9eb3 removed it and narrowed the closed launcher instead.
   - overview.spec.ts also checks the launcher still opens.
7. The progress line "‹i› of ‹N›: ‹name›" was verified in batch.spec.ts, and "Import more" became "Import more documents".
8. Past imports show relative times under 24 hours.

### The other Codex rows

All 38 rows are in 22-WALKTHROUGH.md, "Codex's findings and dispositions":
- **14 fixed:** CX-01, 02, 06, 13, 16, 17, 18, 22, 23, 25, 27, 28, 31, 38.
- **4 deferred** as Open Social's own: CX-03, 12, 32, 33.
- **20 answered**, with reasons. The copy follow-ups go to the orchestrator: group name, S5 wording, same-run duplicate wording and actions above a long table.
- **Of the "your call" items:**
  - fixed: "keep this tab open" (7167dbe);
  - answered: the type and licence help, the denominator note, the assistant's scope and group name, the actions after the table and the duplicate explanation.

### Test totals

- **Final recorded run** at 62b9eb3, 12:16:53Z to 12:22:36Z: **142 passed, 0 failed, 112 skipped**.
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
    - smoke 2 (its login test is the 22-11 expected failure)
  - Phase 21's treasury specs, added to the shared config by that lane, were left out. Their seed needs Phase 21 code this site doesn't have.
- **Kernel phase22 group** for localnodes_import: **OK (265 tests, 6076 assertions)**.
- **Copy rules:** 0 findings.
- **Gemini requests:** 0.

### Walkthrough re-recorded

S1 and S3 changed visibly, so the walkthrough was re-recorded at 62b9eb3. It has 17 steps; the reviewed one had 19. Old steps 2 and 3 (finding Import behind the arrow) are gone, and old step N is new step N − 2 from old step 4 on. Every change, with its new and old step numbers, commits and the Codex rows to recheck, is in 22-WALKTHROUGH.md, "Changed since the Codex review".

### Still open

- Codex's recheck of the changed rows (orchestrator).
- The copy follow-ups listed above.
- Q4, the emoji picker follow-up.
- ROADMAP 22-30 is left `[ ]` for the orchestrator to tick.

## Last fix batch: the Codex recheck (2026-11-07)

The recheck is d65194e:
- 12 rows were fixed;
- 3 were partly fixed (CX-16, CX-21, CX-28);
- it found one new problem, N-01.

The fixes were done test-first: 5 Playwright and 5 Kernel failures were recorded before any fix, in `22-30-RECHECK-RED.txt`.

**Commits:**
- a9c14e4: the tests
- 60b6143: N-01, CX-16, CX-04/07
- 4ae0ec5: CX-05
- 48306af: CX-20
- 7f07481: CX-35
- b130de8: UI-SPEC
- 00b55bb: the import run waits for the answer to show from its start
- the docs commit with this section

Everything is pushed fast-forward to the desktop hub.

**What was fixed:**
- **N-01, S3:** a blocked site's warning is worded as what will happen: "This site blocks automatic imports. Save these pages as PDFs and use Upload files." When every address is on a blocked site, "Upload files" is the primary action and "Import 5 pages" a default button.
- **CX-16, S3:** a site that couldn't be read gets "We couldn't find reuse terms on this site". "Doesn't say its pages can be reused" is only for a site that was read. Both branches are in Kernel tests.
- **CX-04 and CX-07, S2 and S3:** the forms start "Importing into ‹group name›".
- **CX-05, S1:** the intro no longer promises every item becomes searchable.
- **CX-20, S4:** a count note: "25 files, including 1 that can't be imported."
- **CX-35, S7:** a new answer is shown from its start.
- **CX-21, S4:** the walkthrough records a later progress state, "25 of 25: budget.xlsx" (step 7).

**What was answered or logged:**
- N-02 is answered: Title Case is for our page titles, not the titles members give their documents.
- CX-08, 14, 15, 26, 28, 29, 30 and 34 are marked "follow-up (deferred-items)" (e23d3e4).
- CX-36 and CX-37 are marked "moved to 22.2 D-27".

**Totals at 00b55bb:**
- a11y: 142 passed, 0 failed, 112 skipped (the same in the recorded run at b130de8). Phase 21's treasury specs were left out.
- Kernel: 268 tests OK.
- Copy rules: 0 findings.
- Gemini requests: 0.

**The walkthrough** was re-recorded with 18 steps. The changed steps, against the recheck's 17, are in 22-WALKTHROUGH.md, "Changed since the Codex recheck".

## Server-side AI deny for the a11y lane (Codex merge review R1, item 5; 2026-11-07)

**The problem:** the browser guard (`helpers/ai-guard.ts`) only stops AI calls the browser makes. Drupal makes its own while it renders a page (a Topic's Related Topics block embeds a search query) and while it indexes.

**The deny I chose: a test-only module, `localnodes_a11y_ai_guard`.** It sits in `localnodes_platform/tests/modules/`, which Drupal only scans when `$settings['extension_discovery_scan_tests']` is set, so a real site never finds it.
- Every provider call goes through the AI module's `ProviderProxy`, which dispatches `PreGenerateResponseEvent` first and returns a forced output if a listener set one. The module answers there with a canned chat reply or embedding when `$settings['localnodes_a11y_ai_deny']` is on, so the provider is never invoked.
- A last listener counts any call still headed for a provider ("reached") and stops it, so the guard fails closed.
- The counts live in Drupal state, so the suite reads them on the server, not from browser routes.

**Why this and not a settings override of the default providers:**
- Some paths name their provider directly (the search index's embedding engine is set to Gemini), so changing the default provider wouldn't catch them. The event catches every call.
- Having no key alone does stop Gemini before it sends anything ("Could not load the Gemini API key"), but that relies on the provider's own check, and it's no use the day a key is present.
- The lane has both: no key, and the deny.

**The two lane-only settings lines** go in the site's gitignored `settings.local.php` and are never committed (tests/a11y/README.md). At first they were appended to the lane's `settings.php`; see the collapsed-panel follow-up below:
```php
$settings['extension_discovery_scan_tests'] = TRUE;
$settings['localnodes_a11y_ai_deny'] = TRUE;
```

**How the suite enforces it:**
- `global-setup.ts` refuses to run without the deny, enables the module and resets the counts.
- `server-ai.spec.ts` checks a Topic render plus cron and `search-api:index`: calls attempted, all denied, none reached.
- `global-teardown.ts` fails the run if any call reached a provider at any point.

**Commits:**
- 3ad1a77: the tests
- a22dc03: the module
- 3867797: README, proof

**RED:** "Error: the lane has localnodes_a11y_ai_guard enabled / Expected: true / Received: false" (before the module existed).

**Proof (`22-30-SERVER-AI-PROOF.txt`).** With the deny switched off in the lane only, the spec fails and the teardown fails ("2 AI provider call(s) reached a provider…").
- In the first proof run, my fail-closed stop wasn't in place yet. The two calls reached the Gemini provider, which stopped them itself: no key, so nothing was sent.
- With the final code, the guard stops them.

**GREEN, the full a11y run** on a lane checkout at 3867797, 2026-11-07 13:23:44Z to 13:27:57Z:
- 143 passed and 0 failed across the 14 Phase 22 specs, including server-ai 1/1; 112 skipped.
- The one failure in the run is Phase 21's `treasury-titles.spec.ts`. Playwright's file filter `titles.spec.ts` matches it too, and its seed needs Phase 21 code this site doesn't have.
- **Server-side AI calls during the whole run: attempted 387, denied 387, reached 0.**

### Follow-up: the suite's counts stay cumulative (Codex merge review R2, item 4)

**The problem:** `server-ai.spec.ts` used to clear the guard's counts at its start. Those are the counts `global-teardown.ts` checks for the whole run, so an earlier "reached" call (one whose exception the application swallowed) could be erased, and the teardown would pass.

**Now:**
- The counts are reset only in `global-setup.ts`, at the start of the suite.
- The spec takes a snapshot before its steps and checks its own difference: calls attempted, none reached.
- It also asserts that the suite's attempted, denied and reached counts never go down while it runs.

**Commits:**
- 39e1dee: the test, red, still with the old clear
- 884f13f: the fix
- the docs commit with this section

**RED, lane only** (`22-30-SERVER-AI-CUMULATIVE.txt`): with a seeded earlier violation (`reached: 1`), the old spec fails with "the suite's "reached" count only goes up during this spec / Expected: >= 1 / Received: 0". The teardown passed, because the violation had been erased.

**With the fix and the same seed:** the spec passes, and the teardown fails on the seeded violation ("1 AI provider call(s) reached a provider…"), as it should. The seed was removed afterwards and never committed.

**GREEN, the full a11y run** on a lane checkout at 884f13f, 2026-11-07 14:12:56Z to 14:16:58Z:
- 143 passed, 0 failed, 112 skipped, exit 0. The only `✘` is socialblue's login axe check, the 22-11 expected failure.
- **Server-side AI calls during the run: attempted 16, denied 16, reached 0.**
- The file arguments are now `a11y/<spec>`, so `titles.spec.ts` no longer also picks up Phase 21's `treasury-titles.spec.ts`.


### Follow-up: the collapsed AI assistant panel takes no space and no clicks, site-wide

**The problem:** Phase 21's Group Fund walkthrough showed the collapsed chat panel drawn over the page.
- In a live browser the collapsed panel's hidden body already sat below the window. But the body still had its full height (406 px at 1280, 512 px at 320, from ai_chatbot's `height: 80%` below 768 px).
- The body was also painted and took pointer events. Full-page captures draw the part below the window, so it showed over the content.
- The launcher bar also hung 4 px below the window at 1280. ai_chatbot leaves a 50 px strip showing, and our bar is 55 px.

**The fix (`social_ai_indexing/css/deepchat.css`, every page with the chat):**
- The collapsed body has height 0, overflow hidden, visibility hidden and pointer-events none.
- The collapsed panel has height auto, margin-bottom 0 and transform none. It is only its launcher bar, docked at the bottom edge, and the whole bar shows.
- Only the bar sits over the page.

**The test (`chat.spec.ts`, "S7 collapsed panel", member, at 1280x900 and 320x640, on `/group/1/stream`):**
- It checks the body has no box, isn't painted and takes no clicks.
- It checks the panel is no taller than the bar, and the bar is fully inside the window.
- `elementFromPoint` at the four corners of the stream's bottom-right "Read more" link returns the link.
- A click on that link opens its page.
- The lane has no Phase 21 treasury data, so only our page was used.

**RED on the CSS at HEAD** (`22-30-PANEL-RED.txt`): "the collapsed body is not painted / Expected: "hidden" / Received: "visible"", "takes no clicks / Expected: "none" / Received: "auto"", "no taller than its launcher bar / Expected: <= 55 / Received: 406" (320 px: "<= 51 / Received: 512"), "the launcher bar ends inside the window / Expected: <= 900 / Received: 904". The corner hits and the click already passed.

**Found on the way, and fixed:** in one parallel run, "S7 chat, answered" failed: "the answer's first line is in view … Expected: >= 348 / Received: 239.875".
- The cause: DeepChat scrolls to the bottom again 60 ms after content loads, which can land after our single correction at 50 ms (CX-35).
- The test now makes that late scroll on purpose. The old `deepchat-links.js` fails it every time with the same numbers.
- `showAnswerStart` now re-checks at 50, 200, 600 and 1000 ms and stops as soon as the member scrolls, touches or types in the list.

**Lane-only settings:** Phase 21 (c795c6b) moved the lane-only lines into a gitignored `settings.local.php`, which the tracked `settings.php` includes last.
- `global-setup.ts` only reads `Settings::get(...)` and never writes, so it works unchanged with the lines in the include.
- Only its error message and `tests/a11y/README.md` changed: they now point at `settings.local.php`.
- The a11y lane now has its lines in `settings.local.php`, and its tracked `settings.php` is clean.

**Commits:**
- b751293: the tests, red
- c705461: the panel CSS
- 5a16473: the late-scroll fix
- the docs commit with this section, the README and the global-setup message

**GREEN, the full a11y run** on a lane checkout at 5a16473 (14 Phase 22 specs as `a11y/<spec>`), 2026-11-07 14:34:15Z to 14:38:21Z:
- 145 passed, 0 failed, 114 skipped, exit 0.
- That is the 143 from before plus the two collapsed-panel tests. Their steward copies are skipped.
- The only `✘` is socialblue's login axe check, the 22-11 expected failure.
- **Server-side AI calls during the run: attempted 85, denied 85, reached 0.**
- `chat.spec.ts` on its own also passed 7/7 three times in a row.
