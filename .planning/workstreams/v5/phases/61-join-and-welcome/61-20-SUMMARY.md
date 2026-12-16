---
phase: 61-join-and-welcome
plan: 20
subsystem: ui
tags: [group_agreements, stock-classes, drawing-compare, gap-closure, tab-strip, funds-off]

requires:
  - phase: 61-join-and-welcome
    provides: "Plan 19's compare of cut 6a26f29 with the drawing (tests 10 to 16 of 61-UAT.md, second round)"
provides:
  - "Tests 10a, 11, 12, 13 and 14 fixed with stock elements and classes on the module's own markup; 10b and 15 recorded as stock cannot give with stock file lines; 16 not reproduced"
  - "test-results/p61/tabstrip-390.txt (six strip lines, conclusion not-reproduced), sizes-before.txt (sizes, places, probes) and second-round-fixes.txt (one line per test, fixes_head=c2bb627)"
affects: [61-21, 61-22]

requirements-completed: [JOIN-01, JOIN-02, JOIN-03, JOIN-04, JOIN-05, JOIN-06]
plan_head_before: 47a8f3a733400e53d9f82addbf7938ee331a3a8c
plan_head_after: c2bb62793a519a75f2cbab4cf1bfbfcdc0a148dc
commits: 7

actuals:
  tokens: 6100
  tasks: 3
  commits: 7

coverage:
  - id: D1
    description: "Test 16 is settled from six pictures on a funds-off site: one row, active tab in view, in both ways on all three pages (not reproduced)"
    requirement: JOIN-06
    verification:
      - kind: other
        ref: "test-results/p61/tabstrip-390.txt strip lines; Task 1 automated verify printed pass"
        status: pass
    human_judgment: false
  - id: D2
    description: "The publish form holds one stock card headed New rules; the list's cells keep one line in the stock scrolling wrapper; the Published, scroll and accepted-state lines are stock hints; the rules' name is bold and escaped in the accepted message, the changed line and both prompt wordings; the rules' name and the welcome title are stock card titles"
    requirement: JOIN-06
    verification:
      - kind: integration
        ref: "PublishFormLayoutTest, PublishRulesTest, RulesPageCardsTest, RulesPagesFrameTest (all green on fixes_head)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Whether the picture of each fixed look now matches the drawing, and whether the two stock-cannot-give points (Rules box height, heading place at 390) are accepted"
    verification: []
    human_judgment: true
    rationale: "Plan 21's walk takes the pictures and plan 22 compares them with the drawing; a person rules on the stock points"

duration: 125min
completed: 2026-11-30
status: complete
---

# Phase 61 Plan 20: The second round of drawing fixes, stock classes only Summary

**Tests 10a, 11, 12, 13 and 14 are fixed with stock fieldset, `help-block`, `text-nowrap`, `card__title` and bold markup on the module's own pages; 10b (the Rules box's height) and 15 (the heading's place at 390) are recorded as stock cannot give with the stock file lines; the 390 tab strip did not clip on a funds-off site in either way (test 16 not reproduced). All fourteen classes of the module are green on the last fix.**

## Performance

- **Duration:** 125 min
- **Started:** 2026-11-30T13:14Z (06:14 MST)
- **Completed:** 2026-11-30T15:18Z (08:18 MST)
- **Tasks:** 3 (Task 1 changed no tracked file)
- **Files modified:** 11 (all under `html/modules/custom/group_agreements/`)

## Task 1 (tracer): is the 390 strip ours

`cut=47a8f3a733400e53d9f82addbf7938ee331a3a8c` (HEAD at the start; its code under `html recipes tests docker scripts` equals cut 6a26f29's). Site `p61-fundsoff` on port 38161 from `test-results/p61/tabstrip-up.sh` (a copy of plan 18's up-script with only the log's name changed). `neighbors_demo` and `social_demo` were uninstalled in-site and read back (`demo: neighbors_demo=0 social_demo=0`). Accounts `p61-organiser` (group manager of group 1) and `p61-newcomer` (verified), groups 1 and 4 on join method direct. Sign-in links went through the shell environment only; the final grep for a reset path under `test-results/p61` finds none.

`tabstrip-390.txt` (the strip lines, one per page and way):

```
strip: page=stream way=resized rows=1 active_in_view=1 rules_in_view=0 marked=0 scroll_width=390 client_width=390 picture=tabstrip-stream-resized-390.png
strip: page=stream way=phone rows=1 active_in_view=1 rules_in_view=0 marked=0 scroll_width=390 client_width=390 picture=tabstrip-stream-phone-390.png
strip: page=events way=resized rows=1 active_in_view=1 rules_in_view=0 marked=0 scroll_width=390 client_width=390 picture=tabstrip-events-resized-390.png
strip: page=events way=phone rows=1 active_in_view=1 rules_in_view=0 marked=0 scroll_width=390 client_width=390 picture=tabstrip-events-phone-390.png
strip: page=rules way=resized rows=1 active_in_view=1 rules_in_view=1 marked=1 scroll_width=390 client_width=390 picture=tabstrip-rules-resized-390.png
strip: page=rules way=phone rows=1 active_in_view=1 rules_in_view=1 marked=1 scroll_width=390 client_width=390 picture=tabstrip-rules-phone-390.png
strip_stock_files=html/profiles/contrib/social/themes/socialbase/templates/navigation/menu-local-tasks.html.twig html/profiles/contrib/social/themes/socialblue/assets/js/navbar-secondary.min.js
conclusion=not-reproduced
```

Conclusion `not-reproduced` by the plan's rule: no page and way is bad (every one shows one row and the active tab in view), so the clip seen in the journey lead's list did not show on this site at this cut. Pictures are in `test-results/p61/shots/tabstrip-*-390.png` (I looked at the rules page in both ways: one row, Rules marked, "Quick polls" and "Decisions" partly cut at the edges of the stock scroll box as stock does). Test 16's line was written by this task with `commit=none`; no strip change was made.

`sizes-before.txt` (and which shape each probe rule gave Tasks 2 and 3):

```
size_1280: rules_name=32 welcome_title=24 your_acceptance=24 stock_card_title=16
place_390: heading_padding_left=20 heading_text_left=34 card_left=14
probe_publish: width=1280 cards_in_form=1 title_covered=none
probe_publish: width=390 cards_in_form=1 title_covered=none
probe_list: wrapper_client_width=362 wrapper_scroll_width=587 table_width=587 cells_overflow=0
probe_titles: rules_name=16 welcome_title=16 your_acceptance_h5=24
```

- Test 10: both publish probes read one card, heading uncovered: the plain shape (the stock fieldset alone).
- Test 13: `cells_overflow=0`: `text-nowrap` on the table (the wrapper scrolls 587 px of table in 362 px).
- Test 14: probe `rules_name` 16 is smaller than the 32 printed today: fixed with `card__title`. `your_acceptance_h5` 24 is not smaller than `your_acceptance` 24: no `h5` class on "Your acceptance" or "What changed".
- Test 15: `place_390` shows the heading text at 34 px and the cards at 14 px; the stock search found no class that moves it below 600 px only.

One correction to a record: the driver's first read of `place_390` took the hero's `h1` (the group's name) and no card (`heading_padding_left=0 heading_text_left=52 card_left=-999`). It was re-read with the untracked `test-results/p61/tabstrip-place.mjs` (the `h1` that reads "Group Rules", the card holding the rules) and the line replaced; the other lines are as the driver wrote them. Teardown: `tests/walk/site.sh stop` removed the networks `p61-fundsoff_walk` and `p61-fundsoff_walk-edge`; then by the label `com.docker.compose.project=p61-fundsoff` only, `docker rm -f` removed five containers (opensocial, mariadb, qdrant, solr, walk-port; the relayer is at scale 0) and `docker volume rm` the six volumes (`_mariadb-data`, `_opensocial-files`, `_opensocial-private`, `_qdrant-data`, `_relayer-data`, `_solr-data`). No `p61` container, volume or network is left, and no other lane's site was touched.

## Task 2: publish form, list table, scroll line, accepted message

- `2faedd2` (test 10a): `PublishRulesForm::buildForm()` makes `$form['new_rules']` the fieldset itself; the outer card container and the card-block class are gone, so the stock fieldset card (legend as card title, one inner card block) is the only card. The guard in `validateForm()` reads `isset($form['new_rules']['change_summary'])`. `PublishFormLayoutTest` finds the one card headed "New rules" by a `card__title` legend and asserts the form holds exactly one element with the class `card`. Red first: `Failed asserting that actual size 2 matches expected size 1`.
- `cca1a13` (test 13, the scroll line of 11, the accepted message of 12): the list's table takes `text-nowrap`; the scroll line takes `help-block`; the accepted message reads `You accepted <strong>@name</strong>.`. `PublishRulesTest` checks the hint class, the table class, the `table-responsive` parent and the raw response for the bold name. Red first: `Failed asserting that an array contains 'help-block'` and the bold string not found.
- Test 16 was not ours, so step 5 made no change.
- 10b is recorded as stock cannot give with `form-controls.css` lines 100-102 and 170-173 and `textarea.html.twig` line 22 (the stock template removes the `rows` attribute and the stock rule sets `min-height: 106px`), never as fixed.

## Task 3: the rules page's small lines, bold names, card titles

- `4d0d7da` (test 11): the Published line (`RulesPageController`) and the panel's accepted-state line (`AcceptancePanelBlock`) take `help-block`; the panel's missing-rules line keeps body size.
- `9fa9a99` (test 12): the changed-rules line and both `RulesPromptBlock` wordings put the name in `<strong>`, still through the escaping placeholder. A new test (`testTheRulesNameIsBoldAndEscapedInTheMessages`) publishes names holding markup and reads the escaped, bold name in the prompt (both wordings), the accepted message and the rules page's changed line. `RulesPagesFrameTest`'s line needle follows.
- `15a4e92` (test 14): the rules' name (`h2`) and the welcome title (`h3`) take `card__title` and are the first child of their card, before the card block. Tests read the title before the card block. Red first: three `RulesPageCardsTest` methods failed on "The card starts with its title" and the frame test on the name's new markup.
- Test 15 is stock cannot give: no stock class or element keeps `#type page_title` and moves the heading from 34 px to the cards' 14 px at 390 and changes nothing from 600 px up; `.no-padding`, `.padding-xs` to `.padding-lg` and `.no-side-padding` (`base.css` lines 1260-1282) set the padding at every width. Stock files: `page-title.html.twig` lines 20-24, `base.css` lines 1011-1014 and 1636-1645.

### second-round-fixes.txt (in full)

```
base=47a8f3a733400e53d9f82addbf7938ee331a3a8c
test=16 outcome=not-reproduced how=at 390 on a funds-off site from the cut the strip shows one row with the active tab in view on Stream, Events and the rules page, in the page-narrowed way and in the new phone-sized page way (Rules marked on the rules page), so the clip did not show again; pictures tabstrip-<page>-<way>-390.png commit=none
test=10a outcome=fixed how=the publish form's outer card container and the card-block class on its fieldset are gone, so the stock fieldset (drawn as one card, its legend a card title, one inner card block) is the only card; the measured shape was the plain one (one card in the form and the heading uncovered at 1280 and 390) commit=2faedd2
test=10b outcome=stock cannot give how=the Rules box's height (about 106 px against the drawing's 210 px) is set by the stock form rules in html/profiles/contrib/social/themes/socialbase/assets/css/form-controls.css lines 100-102 and 170-173 and the stock textarea template html/profiles/contrib/social/themes/socialbase/templates/form/textarea.html.twig line 22 commit=none
test=13 outcome=fixed how=the acceptance list's table takes the stock text-nowrap class inside the stock table-responsive wrapper (the cells did not overflow their cells with no-wrap, and the wrapper scrolls 587 px of table in 362 px at 390); the scroll line is a stock help-block hint commit=cca1a13
test=11 outcome=fixed how=the scroll line of the acceptance list (commit cca1a13), the Published line of the rules page and the panel's accepted-state line (the panel's missing-rules line keeps the body size) take the stock help-block class commit=4d0d7da
test=12 outcome=fixed how=the accepted message (commit cca1a13), the changed-rules line of the rules page and both prompt wordings put the name inside strong, still through the escaping placeholder; a new test publishes names holding markup and reads them back escaped inside the bold markup commit=9fa9a99
test=14 outcome=fixed how=the titles probe printed the card title at 16 px against 32 px for the name as it was (welcome title 16 against 24), so the rules' name (h2) and the welcome title (h3) take the stock card-title class and are the first child of their card before the card block; the side panel's Your acceptance heading stays as it was because the stock heading-size class printed it at 24 px, not smaller than the 24 px it has commit=15a4e92
test=15 outcome=stock cannot give how=no stock class or element keeps the page title element and moves the heading text from 34 px to the cards' 14 px at 390 and changes nothing from 600 px up: the h1 takes classes h4 section-title in html/profiles/contrib/social/themes/socialbase/templates/system/page-title.html.twig lines 20-24 with 20 px padding all round in html/profiles/contrib/social/themes/socialbase/assets/css/base.css lines 1011-1014 and loses its left padding only from 600 px up in lines 1636-1645; the stock padding helpers in base.css lines 1260-1282 (no-padding, padding-xs to padding-lg, no-side-padding) set the padding on every side at every width, so they change the heading from 600 px up as well commit=none
fixes_head=c2bb62793a519a75f2cbab4cf1bfbfcdc0a148dc
```

### Test classes (each one class per call, log `test-results/p61/phpunit/<Class>.log`, first line `head=c2bb627...`)

The Functional classes ran up to five at a time against the lane's DDEV web container; each exits 1 on deprecation notices only (an `OK (` line, no `FAILURES!`, `ERRORS!` or `No tests executed` line).

| Class | Result | Exit |
|-------|--------|------|
| AcceptErrorTest | OK (3 tests, 81 assertions) | 1 (deprecations) |
| AcceptRulesFlowTest | OK (3 tests, 100 assertions) | 1 (deprecations) |
| ChangedRulesPromptTest | OK (6 tests, 122 assertions) | 1 (deprecations) |
| HiddenGroupRulesTest | OK (2 tests, 68 assertions) | 1 (deprecations) |
| JoinRedirectTest | OK (2 tests, 37 assertions) | 1 (deprecations) |
| PublishFormLayoutTest | OK (5 tests, 102 assertions) | 1 (deprecations) |
| PublishRulesTest | OK (5 tests, 198 assertions) | 1 (deprecations) |
| RulesPageCardsTest | OK (6 tests, 164 assertions) | 1 (deprecations) |
| RulesPagesFrameTest | OK (4 tests, 100 assertions) | 1 (deprecations) |
| WelcomeAfterAcceptTest | OK (3 tests, 65 assertions) | 1 (deprecations) |
| AcceptanceRecordTest (Kernel) | OK (6 tests, 275 assertions) | 0 |
| RulesAccessMatrixTest (Kernel) | OK (6 tests, 788 assertions) | 0 |
| RulesCleanupTest (Kernel) | OK (5 tests, 192 assertions) | 0 |
| RulesRevisionTest (Kernel) | OK (14 tests, 603 assertions) | 0 |

Word scan: the plan's pattern (decision ids, `JOIN`-style ids, plan ids 60-xx and 61-xx, ruling and phase words, the two first names) finds 0 added lines under `html recipes tests docker scripts`; it fires on the plan's two sample lines and not on the plain one. Commit subjects carry the usual `(61-20)` scope; no added line does. The money guard paths and `patches`, `composer.json`, `composer.lock` are unchanged; no CSS, SCSS, Twig, JS or libraries file, inline style or `#attached` was added.

## Commits

| Commit | What |
|--------|------|
| 2faedd2 | publish form fields in one stock card (10a) |
| cca1a13 | list table no-wrap, scroll-line hint, bold name in the accepted message (13, parts of 11 and 12) |
| 4d0d7da | Published and panel accepted-state lines as stock hints (11) |
| 9fa9a99 | bold name in the changed line and both prompt wordings (12) |
| 15a4e92 | card titles for the rules' name and the welcome title (14) |
| 731466a | card test checks no heading in the card block (test fix) |
| c2bb627 | clean-up test reads the name from the card's title (test fix, see Deviations) |

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] Card test's name check was too strict**
- **Found during:** Task 3, the first all-classes run
- **Issue:** `testRulesSitInOneCardWithTheLeadIn` asserted the card block's text does not hold the name, but the accept form's line "You're agreeing to <name>." is inside the card block and holds it.
- **Fix:** the check now asserts the card block holds no `h2` (the name is the card title, not a heading inside the block).
- **Files modified:** `html/modules/custom/group_agreements/tests/src/Functional/RulesPageCardsTest.php`
- **Commit:** 731466a

**2. [Rule 1 - Bug] RulesCleanupTest read the name from a stale path**
- **Found during:** Task 3, the first all-classes run (`Undefined array key "name"` at `RulesCleanupTest.php` line 195)
- **Issue:** `testRevisionOutlivesItsPublisher` read `$page['name']['#value']`; the rules page has held the name inside the rules card since the card was built, so the key was already stale before this plan (found by reading the base code, where the name sits at `$build['rules']['block']['name']`; the class was not run on the base). The file is outside the plan's `files_modified` but inside the module, and the fix is the one-line path; the plan's stop rule for a red class outside its files was weighed against the project rule to fix nearby problems in our own code, and the project rule won.
- **Fix:** reads `$page['rules']['name']['#value']` (the name is now the card's first child).
- **Files modified:** `html/modules/custom/group_agreements/tests/src/Kernel/RulesCleanupTest.php`
- **Commit:** c2bb627
- All fourteen classes were then run again on this code (the logs name `head=c2bb627`).

**3. [Process] place_390 re-read** (see Task 1): the driver's first line was wrong (hero `h1`, no card); the corrected line replaced it.

**4. [Process] Red runs:** Task 2's new assertions and Task 3's card-title assertions were seen failing before the fixes. Tests 11 and 12's new assertions went in with their fixes in separate commits and were not run red on their own.

## Authentication gates

None. The two one-time sign-in links were read in the shell and passed to the driver through its environment only.

## Known Stubs

None.

## Threat Flags

None. T-61-45: the bold markup is in the translatable string and the name goes in through the escaping `@` placeholder only; `testTheRulesNameIsBoldAndEscapedInTheMessages` publishes names holding markup and asserts they print escaped inside the bold markup in the prompt, the accepted message and the changed line. T-61-46: no link in any file under `test-results/p61` (grep). T-61-47: removal by the project label only, no prune. T-61-SC: no package installed.

## Not done on purpose (lane rules)

`.planning/workstreams/v5/STATE.md` and `state.json` were not touched and no state verb was run (concurrent phases); `61-UAT.md` was not edited. `ROADMAP.md` progress was updated with `roadmap update-plan-progress`. No decision was added.

## Self-Check

PASSED. Found: `tabstrip-390.txt`, `sizes-before.txt`, `second-round-fixes.txt`, `tabstrip-390.mjs`, `tabstrip-up.sh` and the changed `RulesCleanupTest.php`; commits 2faedd2, cca1a13, 4d0d7da, 9fa9a99, 15a4e92, 731466a and c2bb627 are in HEAD's history; no container of a `p61-` project exists. The three task verify lines were run last on HEAD c2bb627 and all pass.
