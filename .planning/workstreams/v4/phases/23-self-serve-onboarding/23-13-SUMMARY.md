---
phase: 23-self-serve-onboarding
plan: 13
subsystem: organizer-guide
status: complete
completed: 2026-11-08
tags: [drupal, controller, twig, kernel-test, axe, copy-check, welcome-mail]

requires:
  - phase: 23-04
    provides: "OrganizerWelcomeEmailBuilder and its body template, which link /guide"
  - phase: 23-09
    provides: "the first group, named after the community, that the guide's links point at"
  - phase: 22.1 (plan 07)
    provides: "email--localnodes.html.twig, the template whose footer the welcome mail must use"
provides:
  - "/guide: the organizer guide, route localnodes_platform.guide, shipped by localnodes_platform (GuideController, localnodes_guide theme hook, template, 72ch CSS library)"
  - "Menu link 'Organizer guide' in Open Social's admin menu (parent system.admin)"
  - "T-4 sections: 'Your group's fund' and 'Network fees' (only with localnodes_web3), 'Using the assistant' (always), and the help line"
  - "GuidePageTest (group phase23, 12 tests) and OrganizerWelcomeFooterTest (group phase23, 4 tests)"
  - "check_copy_rules.mjs scans localnodes_platform/templates, src/Controller and src/Plugin/EmailBuilder by default"
  - "checkA11y resultsDir option, PHASE23_RESULTS_DIR export, tests/a11y/guide.spec.ts (steward project)"
affects: [23-20, 23-22, 23-26]

requirements-completed: [ONB-03, PLACE-01, ONB-01]

actuals:
  tokens: 11000      # chars/4 over the code diff of the three commits, .planning excluded (about 44,000 chars, of which the axe JSON is not counted)
  tasks: 3
  commits: 3         # MEASURED: git rev-list --count 1b6ae8b..HEAD at SUMMARY write; the SUMMARY commit follows this file
plan_head_before: 1b6ae8bc04468fa640723bdac79a4f34e9dae276
plan_head_after: 914a813

key-files:
  created:
    - html/modules/custom/localnodes_platform/localnodes_platform.routing.yml
    - html/modules/custom/localnodes_platform/localnodes_platform.links.menu.yml
    - html/modules/custom/localnodes_platform/css/localnodes-guide.css
    - html/modules/custom/localnodes_platform/src/Controller/GuideController.php
    - html/modules/custom/localnodes_platform/templates/localnodes-guide.html.twig
    - html/modules/custom/localnodes_platform/tests/src/Kernel/GuidePageTest.php
    - html/modules/custom/localnodes_platform/tests/src/Kernel/OrganizerWelcomeFooterTest.php
    - tests/a11y/guide.spec.ts
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-guide-default.json
  modified:
    - html/modules/custom/localnodes_platform/localnodes_platform.module
    - html/modules/custom/localnodes_platform/localnodes_platform.libraries.yml
    - scripts/check_copy_rules.mjs
    - tests/a11y/helpers/axe.ts
    - tests/a11y/playwright.config.ts

key-decisions:
  - "The page title is the h1. The route title 'Organizer Guide' prints as the one h1 through Open Social's title block, so the template has no h1 of its own (a second one would break the heading order). The plan said the template 'has one h1'; the page has one h1, and a test asserts the body has none"
  - "Links sit inside the approved sentences, not beside them: 'one group' (to the group list), 'Import tab' (to the first group's Import tab) and 'Open the Fund tab' (to the first group's Fund tab). The words stay word for word; each link text names where it goes. A link shows only when its route exists and the signed-in person may open it, else the same words print as plain text"
  - "The fees section's last sentence ('As an organizer, you can see how much of this month's limit is used.') and its link were NOT shipped: no route for an organizer's monthly-limit page exists in this tree (see below)"
  - "axe on /guide is scoped to the guide region (.localnodes-guide), as 22's specs are. The unscoped page has one serious violation, rule listitem, on socialblue's main navigation, the same pre-existing one 22-11 recorded; it is the site's, not the guide's"

metrics:
  duration: "about 65 min"
  started: 2026-11-08T08:15:00Z
  completed: 2026-11-08T09:20:00Z
  tasks: 3
  files: 14
---

# Phase 23 Plan 13: Organizer guide, T-4 sections, welcome-mail footer test

**Every community site now serves /guide, the approved 23-UI-SPEC section 8 copy word for word: five numbered steps from the sign-in link to a first cited answer, then the fund, fees and assistant sections, then the help line. A Kernel test proves the welcome mail's footer is the 22.1-07 template's, under the card, once; it found no drift.**

## Precondition, recorded

Checked from `/home/dev/Code/localnodes/fresh3-p23` before task work, all held: `scripts/ops/tests/provision-workflow.test.sh` exists, `html/modules/custom/localnodes_import` exists, `provision-instance.yml` has `gemini_key_tier`, `OrganizerCommands.php` carries `localnodes:topic-types` (23-09), `localnodes_platform_theme()` exists (22.1-07), UI-SPEC is approved. The lane is the DDEV project `fresh3-p23`, assigned by the orchestrator.

## What was built

**Task 1 (tracer): the guide.**
- Route `localnodes_platform.guide` at `/guide`, title "Organizer Guide", requirements `_permission: access content` and `_user_is_logged_in: TRUE`. On the lane, an anonymous request gets a 307 to `/user/login?destination=/guide`.
- `GuideController::page()` returns the `localnodes_guide` theme hook with `show_fund`, `show_fees` (both from `moduleExists('localnodes_web3')`, behind the `web3Enabled()` method), three link values, the `localnodes_platform/guide` CSS library (`max-width: 72ch`), and cache contexts `user.permissions` and `user.group_permissions` plus the `group_list` tag, since the links depend on who looks and which group is first.
- The template holds the UI-SPEC section 8 copy in `{% trans %}` blocks: intro, an ordered list of five steps with an h2 each, then `section`s for the fund, fees and assistant (each an h2 outside the list, with `aria-labelledby`), then the help line.
- Menu link "Organizer guide" in Open Social's admin menu (the one its Dashboard sits in, `parent: system.admin`). The welcome mail (23-04) already links `/guide`.
- Live check on the lane (admin session through `drush uli`, curl): HTTP 200, one `<h1>`, `<title>Organizer Guide | LocalNodes</title>`, "one group" links to `/all-groups`, "Import tab" links to `/group/1/import`.

**Task 2: copy check and axe.**
- `DEFAULT_PATHS` gains `localnodes_platform/templates`, `src/Controller`, `src/Plugin/EmailBuilder`; the header is updated. The whole default scan is clean (78 files, 397 strings, 0 findings), and a planted "neighbors" line in the guide template is flagged by the default scan with exit 1.
- `checkA11y` takes `resultsDir`; `PHASE23_RESULTS_DIR` points at `.planning/workstreams/v4/phases/23-self-serve-onboarding/a11y`. `guide.spec.ts` runs in the steward project: h1, title, five h2 steps, the assistant section and help line, reading width, anonymous redirect, and axe.
- `axe-guide-default.json` (committed): 0 violations in the guide region, 11 rules passed.

**Task 3: the welcome mail's footer (T-5).** `OrganizerWelcomeFooterTest` renders the real mail through the command and the mailer stack and reads the HTML with DOMDocument. Four tests, one per behaviour: the footer line exactly once; it is the template's `.footer` block and the card's next sibling, with no "Sent by" or "a community on LocalNodes" anywhere in the card; the card's content table holds the body row only (no footer, header or wallet row); the subject is "Welcome to Repair Collective" and the card opens with the community name cell.

## Monthly-limit page: not present, so the fees section ends after its second sentence

The plan asked for a grep of the routing files for the organizer's monthly-limit page. Result on 2026-11-08, lane `fresh3-p23` (and a read-only grep of `fresh3-p25`'s `html/modules/custom`): no routing file in `html/modules` mentions a monthly limit, and no custom module there has a route with "limit" or "sponsor" in it (the only hits for "monthly" in the whole tree are demo content YAML for events). So the fees body ships as "Some actions in a fund, such as a vote, have a small network fee. Your community pays these fees, so members never do." The last sentence and its link are omitted. `GuidePageTest::testFeesSectionOmitsMonthlyLimitSentenceWithoutThePage` pins this. When Phase 25 adds the page, add the sentence to the fees paragraph and a `monthly_limit_link` variable (the controller's `linkOrText()` and `groupTabUrl()` pattern fits) and change that test.

The Fund tab route did exist: `group_treasury.treasury` at `/group/{group}/treasury`, from `group_treasury.routing.yml`. "Open the Fund tab" links to it for the first group when the person may open it.

## Drift in the welcome mail: none found

The test passed on its first run, so no source file was fixed. Neither `OrganizerWelcomeEmailBuilder` nor `localnodes-organizer-welcome.html.twig` prints a footer or fills the template's footer slot. 23-04's assertions did not expect a footer inside the card, so none changed. `git diff --stat` on `email--localnodes.html.twig` is empty. Because a test that is green first time proves nothing alone, I ran four mutations, each restored afterwards: the body printing its own footer line (fails the once and the under-the-card tests), the `.footer` div moved inside the card (fails the under-the-card test), the wrapper's footer slot filled (fails the slot test), and the name cell emptied (fails the card-opening test).

## Test evidence

Runs use `DDEV_NETWORK=ddev-fresh3-p23_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p23-built scripts/run-phpunit.sh`.

- `--filter GuidePageTest html/modules/custom/localnodes_platform`: red first (8 errors on the missing class and route, 2 failures), then 12 tests, 107 assertions, OK.
- `--filter OrganizerWelcomeFooterTest html/modules/custom/localnodes_platform`: 4 tests, 40 assertions, OK.
- `--filter 'OrganizerWelcomeFooterTest|OrganizerWelcomeTest|LocalNodesEmailTest' html/modules/custom/localnodes_platform`: 31 tests, 324 assertions, OK.
- `html/modules/custom/localnodes_platform` whole module suite: 123 tests, 2576 assertions, OK (107 before this plan, plus 12 and 4).
- `node scripts/check_copy_rules.mjs`: 78 files, 397 strings, 0 findings, exit 0. `bash scripts/tests/check_copy_rules.test.sh`: 12 of 12 pass.
- `LN_BASE_URL=https://fresh3-p23.ddev.site LN_BROWSER_CHANNEL=chromium npx --no-install playwright test -c tests/a11y/playwright.config.ts guide.spec.ts`: 3 passed, "server-side AI calls during the run: []".
- Mutation checks, each restored: removing `_user_is_logged_in` from the route fails `testAnonymousVisitorIsDenied` (the test grants anonymous `access content` so the check is discriminating); forcing `show_fund` true fails `testWithoutWeb3FundAndFeesAreAbsent`; the four footer mutations above.
- What GuidePageTest covers: route path and title; signed-in access; anonymous and no-`access content` denial; a real request answers 200; the intro and five steps word for word in one ordered list with one h2 each and no body h1; fund and fees absent without web3; with web3, all sections after the list in the approved order, outside it, the help line last; the fees sentence omitted; the Fund tab link when it has an address (a subclass overrides `fundTabUrl()`); no place word (the copy-check list) and no wallet, token, gas, chain or crypto word, with and without web3; the CSS library is attached.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] Files the plan's file list does not name**
- **Found during:** Task 1
- **Issue:** The 72ch reading width needs a stylesheet; `localnodes_platform.libraries.yml` is not in the list and `css/localnodes-guide.css` is new. The tracer's "max-width of 72ch" had nowhere to live otherwise.
- **Fix:** Added `css/localnodes-guide.css` and a `guide` library (no colour literal). Also committed `axe-guide-default.json`, the acceptance criterion's results file.
- **Commits:** 89cffec, 2c63075

**2. [Rule 3 - Blocking] The lane had no `node_modules` and no a11y AI guard**
- **Issue:** `fresh3-p23` had neither, and the a11y suite's global setup refuses to run without the guard settings.
- **Fix:** `npm ci --ignore-scripts` from the existing lockfile (no new package). A gitignored `html/sites/default/settings.local.php` carried the two guard settings for the run; afterwards I uninstalled `localnodes_a11y_ai_guard` (which the setup enables) and deleted the file, so the lane is as I found it. 23-26 and 23-20 will need the same two settings lines (see `tests/a11y/README.md`) and `LN_BASE_URL=https://fresh3-p23.ddev.site LN_BROWSER_CHANNEL=chromium` for the run.

### Plan vs. implementation

**3. No h1 in the template.** The plan says the template has one h1. Open Social's title block prints the route title as the page's h1, so a template h1 would be a second one. The page has exactly one h1 ("Organizer Guide"); `testIntroAndFiveNumberedSteps` asserts the body adds none, and `guide.spec.ts` asserts one visible h1 with that name.

**4. The site name is not passed to the template.** The plan's controller line says it returns the theme and "the site name". The approved copy has no place that prints the name, so an unused variable would be dead code. T-23-43 (name passed as a variable, never raw) holds trivially: the guide prints no site name.

**5. axe is scoped to `.localnodes-guide`.** An unscoped scan of `/guide` reports one serious violation, rule `listitem` on `ul[role="navigation"] > li:nth-child(1)` and `.expanded`: socialblue's main nav, the same one 22-11 logged for the login page. It is on every page of the site and not the guide's. The scoped scan finds none, as 22's specs do. If the orchestrator wants the whole page clean, that is a theme fix outside this plan (it should be filed as a todo against the 22.1 brand work).

**6. The Playwright persona is a group manager, not a site manager.** The `steward` persona (a11y-steward) opens the guide; the route needs only a signed-in person with `access content`, so the steward is enough. The menu link for site managers is not browser-tested; the Kernel test does not cover it either. I confirmed it on the lane with `loadLinksByRoute()`: plugin `localnodes_platform.guide`, menu `admin`, parent `system.admin`.

## Known Stubs

None.

## Threat Flags

None. `/guide` is the logged-in page the plan's T-23-42 covers (generic help, no member data); no new endpoint besides it.

## Notes for later plans

- **23-26, 23-20:** use `PHASE23_RESULTS_DIR` through `checkA11y(page, screen, state, { resultsDir: PHASE23_RESULTS_DIR, include: [...] })`; scope `include` to the page's own region for the same socialblue nav reason. Add the spec name to `STEWARD_SPECS`, `MEMBER_SPECS` or `ANONYMOUS_SPECS` in `playwright.config.ts`.
- **Phase 25 (monthly limit):** add the fees sentence and link as described above.
- **23-22 (live guide run):** the guide's step 2 says "Open it from the menu"; on the lane the first group is reached through the group list link "one group" (`/all-groups`), which is what the page links to.
- The one-line items for the orchestrator: UI-SPEC section 8 is followed word for word; no copy was changed.

## Self-Check: PASSED

All nine created files exist; commits 89cffec, 2c63075 and 914a813 are on HEAD.
