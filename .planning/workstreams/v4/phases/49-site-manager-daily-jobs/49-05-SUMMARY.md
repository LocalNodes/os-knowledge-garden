---
phase: 49-site-manager-daily-jobs
plan: 05
subsystem: tests/walk
tags: [walk, playwright, acting-leg, existing-site-leg, site-manager, reports]
requires:
  - phase: 49-02
    provides: the site manager's list of reports and the removal and close rules
  - phase: 49-03
    provides: the member's report dialog and the notices
  - phase: 49-04
    provides: the organizers' Reports page of a group
provides:
  - an acting leg of the walk, local only, on a site made from a content pack
  - the existing-site leg's pages, permission and module read-backs for the cut
  - a one-report check for a site made with a demo module
affects: [tests/walk]
tech-stack:
  added: []
  patterns:
    - "state read back by drush after every step, never from a page's message"
    - "an acting spec that throws unless the base is the local walk address"
key-files:
  created:
    - tests/walk/seed-jobs.php
    - tests/walk/jobs.spec.ts
    - tests/walk/report-dialog.mjs
    - tests/walk/report-once.mjs
    - tests/walk/cuts/site-manager-jobs.pages
  modified:
    - tests/walk/playwright.config.ts
    - tests/walk/local.sh
    - tests/walk/compose.walk.yaml
    - tests/walk/existing.sh
    - tests/walk/existing.spec.ts
    - tests/walk/seed-reports-walk.php
    - tests/walk/README.md
    - html/modules/custom/localnodes_platform/js/group-tabs.js
    - tests/group-tabs-more.test.ts
decisions:
  - "seed-jobs.php replaces the plan's seed-walk.php: that file is the fund walk's seed and stops without its votes group."
  - "The acting site is made from a content pack (localnodes_demo_packs, lanternrow) because social_demo mutes status messages and the sentence after a report could not be counted otherwise."
  - "The close-address refusal uses the visitor's own session-derived token, made the way the page tests make it, never printed or kept."
  - "The cut's folder name site-manager-jobs-1128 is the executor's choice; the plan does not name it."
  - "Second check, one issue: group-tabs.js scrolls the phone's tab strip to the current tab again when the page has loaded, when its fonts are in and when the strip's size changes. The person who checks widened the plan by that one file; nothing else outside tests/walk changed."
plan_head_before: 6c6f4aa19d7b58cb5c42e6064400f096a72225b9
plan_head_after: 8f58f101b62c6fad556cf78fbaf54909f086951e
commits: 13
requirements-completed: [G17]
actuals:
  tokens: 24000
  tasks: 4
  commits: 13
coverage:
  - id: D1
    description: "Acting leg: a member reports in an open and a members-only group; the site manager removes a reported post, closes another report, blocks a person and edits a site page written by another account; each read back by drush"
    requirement: G17
    verification:
      - kind: automated_ui
        ref: "tests/walk/local.sh with WALK_ACTING=1 (test-results/walk/site-manager-jobs-acting-final, 10 of 10 PASS, exit 0)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Refusals inside a members-only group: no row, no leak in page or source, no notice, 403 on the three delete forms and on the close address with the visitor's own token, for a site manager in no group and one who is a plain member"
    requirement: G17
    verification:
      - kind: automated_ui
        ref: "tests/walk/jobs.spec.ts#Refusal tests (acting-final/readback.txt)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Existing-site leg: modules, permissions, organizer role, reasons, 22 administrator gains and 28 page lines on a site installed from the published version (hub ref parked/cut-1128a-three-items, bfc89cf98, tree 7283aee83efe) and moved to the branch head ca0f59d39"
    requirement: G17
    verification:
      - kind: automated_ui
        ref: "cut-walks/site-manager-jobs-1128/tooling/run-existing.sh (existing-here.sh bfc89cf98 ca0f59d39 site-manager-jobs); the earlier run from e62e692cd is superseded"
        status: fail
    human_judgment: true
    rationale: "Every check passes; the leg's overall line is FAIL because of three BROKEN LOOK lines: the two assistant-widget overlaps (both also on the published version) and one new one (the organizer's Reports tab out of view in the phone strip on the site moved from the published version). The lane decides."
  - id: D4
    description: "Built pages beside the approved pictures 1a to 3b; unchanged pages beside their earlier pictures"
    requirement: G17
    verification: []
    human_judgment: true
    rationale: "A look comparison needs a person; no earlier pictures exist for the unchanged pages."
status: complete
checkpoint_approved: "Task 4, human-verify: approved by the person who checks on head d98605084, 12:24 on 28 November 2026"
---

# Phase 49 Plan 05: The site manager's daily jobs, walked Summary

**A tab strip on a phone that scrolls to the current tab again once the page, its fonts and the strip's size have settled (Reports in view 30 of 30 after the change, about half before), an acting leg of the walk (11 of 11 pass at the head on a content-pack site) and an existing-site leg, run from the published version (hub ref parked/cut-1128a-three-items, bfc89cf98, tree 7283aee83efe) to the branch head, whose checks all pass and whose line is FAIL for three phone-width BROKEN LOOK lines: two assistant-widget overlaps that are on the published version too, and the organizer's Reports tab out of view in the strip.**

## Performance

- **Duration:** about 55 minutes of this session (after an earlier session's context was compacted)
- **Started:** 2026-11-28T10:19 (-07:00)
- **Completed:** 2026-11-28T11:12 (-07:00)
- **Tasks:** 4 of 4 done; Task 4 (checkpoint) approved by the person who checks, 12:24 on 28 November 2026 (see "The check's outcome")

## Accomplishments

- **Task 1, the seed** (`fcb0e18ff`): `tests/walk/seed-jobs.php` makes its own people, two groups (one open, one members-only), items and reports by name, resets them on re-run and prints `JOBS_JSON`.
- **Task 2, the acting leg** (`9b3e374c2`): `jobs.spec.ts` with 10 tests, local only (`playwright.config.ts` throws for any other base or mode), made by `local.sh` with `WALK_ACTING=1` on a site from the `lanternrow` pack. Three jobs, the member reports, the refusals, the organizer's Reports page, the unchanged pages' pictures and the pictures beside the approved set. Final run on `03037e84d`: 10 of 10 PASS, exit 0.
- **Task 3, the existing-site leg** (`03037e84d`, `d6fc6318f`, `6d064a618`): pages for the cut, the module, permission, organizer role, reasons and "what the site manager must not hold" read-backs, a one-report check for a demo-module site. Final run: all 28 page lines as expected, read-backs as expected, summary line FAIL for two BROKEN LOOK lines. That run installed from e62e692cd (a merge on hub main, not what any site runs) and is superseded by the rerun below.
- **Task 3, rerun from the published version** (the check came back with issues; no new task commit): the existing-site leg was run again from the published version to the branch head: hub ref `parked/cut-1128a-three-items`, commit `bfc89cf98e41c7c42e20b714aec0070d23899ed3`, tree `7283aee83efe93b208ec1f1d22b3b3a0f18e85b2`, read from the hub at 11:27 on 28 November (public main `2836354d57cffc86b0cfd8a387ca0d7aae25d796` is given as having that tree; it is not in this checkout and was not read). Moved to `ca0f59d393ca0aa4d605e56070c90ca3fdccc4d5`. Result: FAIL line, all 28 page lines as expected, all read-backs as expected, 22 administrator gains exactly, three BROKEN LOOK lines. The moved site already had the notification list's own-notices filter and the organizer's link to the people who decide (both are in the published tree and identical in the head). The before pictures of the stock pages and the two overlap questions were taken between the install and the move by a hook copy kept in `cut-walks/site-manager-jobs-1128/tooling/` (not in the repository); that copy is the repository's leg plus the five hook lines of the morning's cut copy, because that copy as it is lacks the seed step, the gains check and the placeholders this cut needs.
- **Second check, the tab strip** (`6f6aadaae`, `f0c395e24`, `8f58f101b`): see the section below. The acting leg at `8f58f101b`: 11 of 11 pass; the strip counts after the change: 30 of 30 in view.
- **Task 4:** `summary.txt` (rewritten for the rerun; the earlier one kept as `summary-from-e62e692cd-superseded.txt`) and the evidence are in `~/Code/localnodes/lead-handoff/cut-walks/site-manager-jobs-1128/site-manager-jobs/`. The checkpoint came back approved (see "The check's outcome" below).

## Task Commits

0. In order of time, after these five: `7100181be` and `130c2741b` (pictures of the open menus), then the three of the second check below.
1. `fcb0e18ff` test(49-05): the acting leg's seed makes its own people, groups, items and reports by name
2. `9b3e374c2` test(49-05): the acting leg, local only, on a site made from a content pack
3. `03037e84d` test(49-05): the existing-site leg opens the site manager's edit and delete pages and a member's post, and one report is made on its site
4. `d6fc6318f` test(49-05): the existing-site leg reads back the modules, the organizer role's permission, the reasons and what the site manager must not hold
5. `6d064a618` test(49-05): the existing-site leg's member page is the group stream, and the three non-members are sent away from the Reports page of an open group

`git rev-list --count 6c6f4aa19..6d064a618` = 5. Until the second check no file under `html/`, `docker/`, `scripts/` or `patches/` changed; since `6f6aadaae` one file under `html/` has (below), so the walk image of the head is `localnodes-walk:8f58f10`.

## Changes to `existing.sh`, `lib.sh` and seed files, file by file

- `tests/walk/existing.sh`: reads `REPORTS_JSON` from the cut's seed output and passes `WALK_SITE_PAGE`, `WALK_OPEN_TOPIC`, `WALK_CLOSED_TOPIC`, `WALK_POST` to the spec; the summary's grep also takes `READBACK` lines. No step between the install and the move was built.
- `tests/walk/lib.sh`: not changed.
- `tests/walk/seed-reports-walk.php`: adds a site page, an open group and a members-only group each with a topic, and the outside post; prints `READBACK` lines (modules, what the site manager must not hold, organizer group role permission, report reasons, administrator "administer views").
- `tests/walk/seed-jobs.php`: new (the acting site's seed).
- `tests/walk/existing.spec.ts`: placeholders `{site_page}`, `{open_topic}`, `{closed_topic}`, `{post}`.

Other changed files: `jobs.spec.ts`, `report-dialog.mjs`, `report-once.mjs`, `playwright.config.ts`, `local.sh`, `compose.walk.yaml` (`DEMO_MODULE` and `DEMO_PACK` read `WALK_DEMO_MODULE` and `WALK_DEMO_PACK`, same defaults as before), `cuts/site-manager-jobs.pages`, `README.md`.

## Second check: the organizer's Reports tab on a phone

The person who checks returned Task 4 unapproved with one issue: on a phone (390 px) the organizer's Reports page shows its own tab out of view in the group's tab strip about half the time (21 of 42 in view); the two stock tabs before it (Members, Manage members) are in view every time. They widened what this plan may change by exactly one file, `html/modules/custom/localnodes_platform/js/group-tabs.js`, the function that scrolls to the current tab, with the instruction to scroll again when the page has finished loading and its fonts are in, and when the strip's size changes; no CSS, no template, no other script, no stock file.

**What changed (`6f6aadaae`, one file, 49 lines added, 1 removed).** `showCurrent()` keeps its swap of the current tab into the shown list (900 px and wider) and now ends with `scrollToCurrent(nav)`, the sideways scroll that was inside it, moved out unchanged. A new `watchSize(nav)`, called once from the behavior, calls `scrollToCurrent()` again when the window's `load` event fires (when the page is not already complete), when `document.fonts.ready` resolves, on every `loadingdone` of `document.fonts`, and from a `ResizeObserver` on the nav, `.navbar-scrollable`, each `ul` and each `li` (re-observed when the DOM under the nav changes). `scrollToCurrent()` moves the strip only when the current tab is not fully in the strip's box, as before. The cause is the reading the person gave (the scroll ran once, when the page's scripts started, and the tabs' widths changed afterwards); the walk's counts below agree with it, but I did not separate which of the three triggers does the work, so it is a reading that held, not a proof.

**Counts, the lane's own tool (`strip.cjs`, unchanged), 390 px, a new browser window each time, as the group's organizer, on a fresh site at the head:**

| Page | Before | After (`8f58f10`) |
| ---- | ------ | ----------------- |
| Reports, Maple Street Neighbors (/group/5/reports) | 3 of 6, 3 of 6, 4 of 6 (three tries on the fresh site) | 6 of 6 |
| Reports, Garden Committee (/group/6/reports) | 2 of 6, 5 of 6 | 6 of 6 |
| Members (/group/5/members) | 6 of 6 | 6 of 6 |
| Manage members (/group/5/membership) | 6 of 6 | 6 of 6 |
| Topics (/group/5/topics), the middle tab of my choice | not counted before | 6 of 6 |

The before counts and their pictures are the person's own and stand as they were: `strip/strip.txt`, `strip-2/strip.txt`, `strip-3/strip.txt` in the summary folder (with the two moved sites, 21 of 42). After counts and one picture for each try: `strip-after/` in the same folder (31 files, no OUT OF VIEW line). The slot was taken for the run and given back; the walk site was stopped and its own two networks removed by name; no container of it is up.

**The walk's line (`8f58f101b`, `tests/walk/jobs.spec.ts`).** One more test, "The organizers' Reports page on a phone: its own tab is in view every time it is opened": six times, each in a new window at 390 wide, signed in with a link made then, it opens the members-only group's Reports page and reads whether the active tab is "Reports" and inside the strip's box and the screen (the test the existing-site leg's look check uses). It fails when it is out of view even once. At the head: 6 of 6 in view (`readback.txt`: "READ-BACK: on a phone (390 wide) the organizer's Reports page shows its own tab in view each of 6 times, each time in a new window: 6 of 6 in view"). The acting leg at `8f58f101b`: 11 tests, 11 passed, walk exit status 0 (`acting-at-8f58f10/`).

**A test of the script (`f0c395e24`).** The module `localnodes_platform` keeps no test of this script inside its own folder (its `tests/js/` holds one test, for another script); the repository's `tests/group-tabs-more.test.ts` loads the real `group-tabs.js` in a browser, so one test went there, in a second `describe` at 390 px: a strip of fifteen tabs with the current one last, tabs made wider after the script ran, the current tab must come back into view within three seconds. Against the script as it was (`git show HEAD:` of the file, before the change) that test fails; against the new one it passes (5 of 5 in the file). If the person reads "the module has any" as the module's own folder, this commit is the one to drop; nothing else depends on it.

**The existing-site leg was not run again.** The person's order for this round was the walk's line, the counts and the acting leg. The third BROKEN LOOK line of that leg (the organizer's Reports tab out of view on the site moved from the published version) is therefore not read from that leg after the change; the counts above are on a fresh site, not on a moved one.

**What else I saw in `group-tabs.js` and left as it is** (the person's bound: name it, do not change it):

1. `makeRoom()` (900 px and wider) folds tabs once, when the "More" button is first made; it is not run again when the tabs' widths change later, so the same late change of width could leave the last shown tab under the button on a wide screen. Not seen in a run; not touched.
2. The `MutationObserver` on the nav (`subtree`) runs the whole `enhance()` on every change under it, including the changes `showCurrent()` makes itself by moving tabs; it settles because the second pass finds nothing to move. My `watchSize()` adds a second small `MutationObserver` only to re-observe new elements for the `ResizeObserver`.
3. `scrollToCurrent()` centres the current tab with `scrollLeft +=`; if the page ever sets `scroll-behavior: smooth` on that element the move would animate and the later checks would read it mid-way. The theme's own files I looked at set none for it; not checked further.
4. The lane's tool prints "strip scrolled 0 of 0" for every try, in view or not, though the pictures show the strip scrolled: it reads `.navbar-scrollable`, and the element that scrolls is inside it. Its in-view verdict agrees with the pictures; the scroll figure is not meaningful. Tool not changed.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] seed-walk.php not usable for the acting site**
- **Found during:** Task 1
- **Issue:** `seed-walk.php` is the fund walk's seed and throws without the "A11y Votes" group.
- **Fix:** a new `seed-jobs.php`; the a11y seeds and fixtures are not run on the acting site.
- **Commit:** `fcb0e18ff`

**2. [Rule 1 - Bug] Status messages muted on demo-module sites**
- **Found during:** Task 2
- **Issue:** `social_demo` mutes status messages, so the sentence after a report could not be counted.
- **Fix:** the acting site is made from a content pack, with `localnodes_demo_packs` and `social_demo` off; the demo-module case is shown with `report-once.mjs` on the existing-site leg's site.
- **Commit:** `9b3e374c2`

**3. [Rule 1 - Bug] Mistakes in the existing-site leg's own first expectations**
- **Found during:** Task 3, first run
- **Issue:** the pages file looked for `/flag/flag/report_post/` (the real address is `/flag/details/flag/report_post/`), used a post's own page (it has no menu), and expected the refusal page for a site manager outside an OPEN group (that group sends the person to its first page).
- **Fix:** the member page is the group stream; the site manager and administrator-without-a-group are `expect sent away`; `report-once.mjs` finds the post as a card on the member's stream.
- **Commit:** `6d064a618`

**4. [Rule 3 - Blocking] Evidence files cleared on a worker restart; a blocked person gets no sign-in link; a filter address that answers 404**
- **Fix:** `local.sh` clears the files; the sign-in link for the blocked-person check is made before the block; Ola's row is read from the unfiltered People list. Commit `9b3e374c2`.

**5. [Widened by the person who checks] One file under `html/` changed**
- **Found during:** the second check of Task 4
- **Issue:** the organizer's Reports tab on a phone was out of view about half the time.
- **Fix:** `group-tabs.js`, as the section above says. This is not a deviation of mine; the limits block forbade it, and the person who checks lifted it for that one file and named the proof; the proof is the table above.
- **Commits:** `6f6aadaae` (the script), `f0c395e24` (its test), `8f58f101b` (the walk's line).

### Not done, and why

- The plan's `<cut>` folder name was not given; `site-manager-jobs-1128` is the executor's choice.
- "Before" pictures: taken in the rerun, between the install and the move, by the hook copy (not built into `tests/walk/existing.sh`), into `~/Code/localnodes/lead-handoff/site-manager-jobs-screens/` with side-by-side pairs in `pairs/`. Block on People: open for the site manager and the administrator before and after. Delete page of topic 14: Access denied (403) for both on the published version, the confirmation after the move, so there is no before picture of the stock confirmation form itself; it would need its writer, and was not taken (one rerun).
- Not rerun in the first round, as the check said: the acting leg (10 of 10, accepted). Run again at the head in the second round (11 of 11).
- No GSD tool calls were used; no `state.*` or ROADMAP write (the orchestrator owns them).

## The check's outcome (Task 4)

Approved, 12:24 on 28 November 2026, on head `d98605084`. The person who checks, word for word: "Task 4 of plan 49-05 is approved by me on head d98605084: acting leg 11 of 11, the pictures looked at, the 22 gains, and the Reports tab in view 12 of 12 after the change where it was 21 of 42 before (stock and middle tabs still 6 of 6 each)."

On the added test in `tests/group-tabs-more.test.ts`: "the test in tests/group-tabs-more.test.ts STAYS". The commit `f0c395e24` is kept.

On the things seen in `group-tabs.js` and left as they are (the person wrote "the three things left as seen in the script"; the section above numbers four, and all four stay as they are): "right to leave; they are named in the summary".

The existing-site leg's first line stays FAIL as printed above. Nothing was run, changed or committed for this approval except this file.

## Findings for the lane (not repaired; the plan forbids repairs here)

1. (Rerun) Three BROKEN LOOK lines stand on the site moved from the published version. The two below are on the published version too: the stream one as the member (literal line from the published site in `summary.txt`); the edit-page one cannot be asked of the site manager there (403: "edit any page content" is added by this cut) but the same page and the same control ("About text formats") are covered for the administrator on the published version. The third is new: `/group/1/reports, organizer, phone 390 px: the active tab "Reports" is out of view in the strip`; the site installed from e62e692cd passed it. Not repaired. Earlier text, kept: two BROKEN LOOK lines, literal: `/group/1/stream, member, phone 390 px: OVERLAP at the first screen: div.chatbot-socialblue.ai-deepchat ... covers button.social-emoji-trigger "Pick an emoji"` and `/node/36/edit, sitemanager, phone 390 px: OVERLAP ... covers a.icon-before "About text formats"`. The cut does not touch the widget; the rerun ran them on the published version (above).
2. A site manager or an administrator without a group, not a member of an OPEN group, is sent to the group's first page from `/group/<id>/reports` (answer 200). Plan 49-04's summary says such a site manager gets the refusal page; in a members-only group the acting leg sees 403.
3. On a site with `social_demo` on, "Your report has been submitted." does not show (0 times); on the pack site it shows once and then not on the next page.

## Known Stubs

None.

## Threat Flags

None. The acting leg stays local: `playwright.config.ts` throws for any other base address or mode (two refusals are kept in `wrong-base-refusals.txt` in the summary folder).

## Self-Check

- FOUND: tests/walk/seed-jobs.php, tests/walk/jobs.spec.ts, tests/walk/report-dialog.mjs, tests/walk/report-once.mjs, tests/walk/cuts/site-manager-jobs.pages
- FOUND commits: fcb0e18ff, 9b3e374c2, 03037e84d, d6fc6318f, 6d064a618 (all on this branch after 6c6f4aa19)
- FOUND: `~/Code/localnodes/lead-handoff/cut-walks/site-manager-jobs-1128/site-manager-jobs/summary.txt`
- FOUND commits of the second check: 6f6aadaae, f0c395e24, 8f58f101b.
- Under html/, docker/, scripts/ and patches/ only `html/modules/custom/localnodes_platform/js/group-tabs.js` changed since 6c6f4aa19, by the person's order; `git diff --stat 6c6f4aa19..HEAD -- html docker scripts patches` shows that one file.

## Self-Check: PASSED
