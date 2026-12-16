---
phase: 22-document-importer-cited-group-answers
plan: 28
subsystem: accessibility-gate
tags: [a11y, axe-core, playwright, wcag22, copy-rules, token-parity, d-05, d-04, place-01, des-01]
status: complete

requires:
  - phase: 22-11
    provides: "Playwright + axe harness, personas, seed.php, checkA11y()"
  - phase: 22-21
    provides: "Chat block 'AI assistant', LocalNodes DeepChat template and deepchat-links.js (Source n markers)"
  - phase: 22-22
    provides: "AI overview panel, /api/ai/overview {summary_html, sources}"
  - phase: 22-31
    provides: "Overview members-only ('use ai overview')"
provides:
  - "tests/a11y/chat.spec.ts (S7 closed/open/answered, no chat on import screens)"
  - "tests/a11y/overview.spec.ts (S8 visitor none, member loading/loaded/nothing-to-say)"
  - "tests/a11y/fixtures/canned-ai.ts (recorded RQ-01/RQ-02 bodies in the real controller shapes)"
  - "tests/a11y/helpers/ai-guard.ts (routes /api/deepchat and /api/ai/overview; assertNoLiveAi)"
  - "LN_BROWSER_CHANNEL env for the a11y config and global setup"
  - "scripts/check_copy_rules.mjs (--extra, --only-extra) + scripts/tests/check_copy_rules.test.sh"
  - "a11y/README.md: index of every axe result with serious/critical counts"
affects: [22-29, 22-30]

actuals:
  tokens: 11400    # chars/4 over the specs, fixtures, guard, copy script and test, README and config diff (45,405 chars); axe JSON excluded
  tasks: 2
  commits: 4       # MEASURED: git rev-list --count 88ed8c3..4ffa19c. 3 are this plan's (9f08032, b4be0c1, 4ffa19c); 80d20be is another session's
plan_head_before: 88ed8c3dd01de62100c1a30dced7c57f19bf4133
plan_head_after: 4ffa19ce74881f6c168d8d453cd3cbf1667247ca

tech-stack:
  added: []
  patterns:
    - "Canned AI in browser tests: page.route() fulfils the AI endpoints with recorded bodies, and a page 'request' counter fails the test on any AI request the route didn't fulfil"
    - "Guard proof kept in the suite: a test whose route aborts asserts the guard throws (abort never leaves the browser)"
    - "Specs that span two personas list themselves in both projects and skip per test via testInfo.project.name in beforeEach"
    - "Copy check reads only person-facing strings (Twig text/attrs, t() literals, prose constants, Drupal.t/textContent, YAML copy keys); copy-allow comments mark organizer/developer-only text"

key-files:
  created:
    - tests/a11y/chat.spec.ts
    - tests/a11y/overview.spec.ts
    - tests/a11y/fixtures/canned-ai.ts
    - tests/a11y/helpers/ai-guard.ts
    - scripts/check_copy_rules.mjs
    - scripts/tests/check_copy_rules.test.sh
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/README.md
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S7-closed.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S7-open.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S7-answered.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S8-loading.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S8-loaded.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-28-COPY-RULES-RED.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-28-COPY-RULES-GREEN.txt
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-28-GUARD-PROOF.txt
  modified:
    - tests/a11y/playwright.config.ts
    - tests/a11y/global-setup.ts
    - html/modules/custom/localnodes_import/src/Entity/ImportItem.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S1-empty.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S2-empty.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S2-error.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S2-filled.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S2-finished.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S2-in-progress.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S2-rights-unticked.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S3-empty.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S3-error.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S3-filled.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S4-finished.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S4-in-progress.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S4-refresh.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S5-paged.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S5-populated.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S6-file.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-S6-web.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-login-empty.json
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md

key-decisions:
  - "S7 and S8 run on canned AI bodies recorded from 22-27's live run, with a guard that fails on any unfulfilled AI request (orch ruling 2026-11-06). A live check of both states follows after 22-27 day 4."
  - "The suite ran on desktop-dev in a new throwaway DDEV project, fresh3-a11y, with no Gemini key, because the Mac's load was over 10 (orch ruling). fresh3-desk was not touched."
  - "The plan's result-file verify is filtered to the S1-S8 files and reads .violations. axe-login-empty.json is socialblue's login page, a known expected-fail and not a Phase 22 screen."

requirements-completed: [DES-01]

duration: 45min
completed: 2026-11-06
---

# Phase 22 Plan 28: Accessibility gate, copy rules and token parity Summary

**All 22 Phase 22 screen states (S1 to S8) have zero serious or critical axe violations on a fresh install. The chat and overview states ran on canned AI that a guard keeps from going live. The copy-rule check and token parity both pass.**

## Performance

- **Duration:** about 45 min (2026-11-06, about 22:00 to 22:45 UTC, including a 19-minute PHPUnit run on the desktop)
- **Tasks:** 2 of 2
- **Commits:** 9f08032, b4be0c1, 4ffa19c (plus this docs commit)

## Where it ran

- **Mac DDEV (`fresh3`):** not used for any test run. The coordinator stopped heavy work on the Mac because its load average stayed above 10. The Mac ran only the key check and the light Task 2 scripts. Its Gemini key, read from the web container's environment with only the prefix printed, starts `AIzaSy` and is 39 characters long. Every Gemini key starts `AIzaSy`, so the prefix doesn't tell keys apart. settings.php line 68 feeds this env var to the key module.
- **desktop-dev, new DDEV project `fresh3-a11y`** (`~/Code/localnodes/fresh3-a11y`, `http://fresh3-a11y.ddev.site:33000`; DDEV moved the router to port 33000 by itself because port 80 was taken). The code is a `git bundle` of `main` at 9f08032, cloned there, then fast-forwarded with an incremental bundle to **b4be0c1**. The suite ran at b4be0c1.
  - **Install, 2 min 24 s** (2026-11-06T22:16:00Z to 22:18:24Z): `ddev start` (key check), `ddev composer install` (22:16:37Z), `drush si social` (22:16:51Z), `drush en localnodes_platform` (22:18:04Z), `drush cr`. Nothing was indexed, and no Qdrant collection was made. `scripts/install.sh` wasn't used because it asks for and writes a Gemini key.
  - **No key:** `ddev exec printenv GEMINI_API_KEY` gave 0 characters before composer ran, and the script would have stopped otherwise. `.ddev/.env` is gitignored, so no bundle carries it. The global DDEV config has `web_environment: []`.
  - Composer skipped two patches, the views options-callback patch and the redirect language patch ("Could not apply patch! Skipping."). fresh3-desk's own install log (`~/Code/localnodes/setup.log`) shows the same two skips, so they're not caused by this plan, and nothing failed because of them.
  - fresh3-desk (22-27 day 3's site) and siwe-beta9 (Phase 19) were not touched. <server-ip> was not used.
- **Browser:** Playwright's Chromium headless shell 153.0.8010.12 (`npx playwright install chromium` on desktop-dev; Node v24.21.0 from nvm), with `LN_BROWSER_CHANNEL=chromium`.

## Results

### Task 1: the full suite

`LN_BASE_URL=http://fresh3-a11y.ddev.site:33000 LN_BROWSER_CHANNEL=chromium npx playwright test -c tests/a11y/playwright.config.ts`

- **28 passed, 9 skipped, 0 failed** (34.4 s, 2026-11-06T22:23:25Z). Each of the 9 skips is the other persona's half of a two-project spec. The login smoke test is `test.fail()` and failed as expected.
- **Axe files: 23 in total. The 22 S1 to S8 files have 0 serious and 0 critical findings.** The 23rd file, `axe-login-empty.json`, has 1 serious finding (`listitem` in socialblue's main nav). That page isn't a Phase 22 screen, and its finding predates the phase (22-11). See `a11y/README.md`.
- New states: S7 closed, open and answered, and S8 loading and loaded. Every S1 to S6 file was rerun on the fresh install, and nothing regressed.
- **Screens fixed: none.** No S1 to S8 state had a serious or critical violation, so no screen needed a fix commit.
- The axe results really cover the canned content. `axe-S7-answered.json` has 40 hits on `ln-cite` and `ln-source` (axe followed DeepChat's open shadow root), `axe-S8-loaded.json` has 36 on `ai-overview__marker`, and `axe-S8-loading.json` checked the skeleton.
- What the specs check beyond axe:
  - The chat header is "AI assistant" while collapsed, and the first message matches the copy table.
  - The RQ-01 question is the one sent. Each inline marker's name is `Source 1: Bioregionalism`, with a root-relative href and no `target`. The "Sources" label sits above an ordered list of `[1] Bioregionalism` items.
  - The steward sees no chat on `/group/<id>/import`.
  - An anonymous visitor sees no overview panel, and the page sends 0 requests to `/api/ai/overview`.
  - For a member, the overview loads with `aria-busy="true"`, three skeleton lines and the hidden text "Writing an overview of the results". The header and disclosure copy match. Markers are numbered by first use with no gaps (1, 1, 2), every Sources link is root-relative, and no type word follows the links. A query with nothing to say removes the panel, and no element is left with `aria-busy`.

### No live AI: the canned bodies and the guard

- **Endpoints:** `POST /api/deepchat` goes to `DeepChatApi::api()`, which returns `{html, should_continue}`. `GET /api/ai/overview?q=` goes to `AiOverviewController::overview()`, which returns `{summary_html, sources:[{n,title,url}]}` or `{summary_html:null}`. `/api/deepchat/session` and `/ajax/chatbot/message-skeleton/*` don't call AI, so they aren't routed.
- **Fixtures** (`tests/a11y/fixtures/canned-ai.ts`, marked as recorded and canned in a comment):
  - Chat: RQ-01's recorded `answer` (2026-11-06T05:04:21Z), turned into what CommonMark and Xss::filter produce.
  - Overview: RQ-01's two sentences plus RQ-02's first sentence (05:04:46Z), as `AiOverviewService::toHtml()` would output them, with sources [1] Bioregionalism and [2] Cosmo-Localization.
- **Guard** (`tests/a11y/helpers/ai-guard.ts`): a page `request` listener counts every request to those two paths, and the route handler counts the ones it fulfils. `assertNoLiveAi()` runs in every S7 and S8 test's `afterEach` and fails if any were seen but not fulfilled.
- **Guard proof, two ways:**
  1. **A permanent test, "AI guard › guard fires on an AI request the route did not fulfil".** Its route aborts, and the page fetches `/api/ai/overview`. The test then asserts 1 seen, 0 fulfilled, and that `assertNoLiveAi` throws. It passes in every run. `abort()` never leaves the browser.
  2. **A one-off with the route disabled** (`22-28-GUARD-PROOF.txt`). On desktop-dev only, the answered test's `await fulfil(CHAT_RQ01_RESPONSE)` was temporarily changed to `await route.abort()`. The test was run, then the file was restored with `git checkout -- tests/a11y/chat.spec.ts`; nothing was committed. Result: 1 failed. The markers never appeared, and the guard reported `"seen": 1, "fulfilled": 0, "unfulfilled": ["POST http://fresh3-a11y.ddev.site:33000/api/deepchat?…"]` with the message "every request to an AI endpoint was answered by the canned route, none went live". The aborted request never reached the site, and the site has no key anyway.
- **Gemini requests spent by this plan: 0.**

### Task 2: copy rules and token parity (run on the Mac; light)

- **RED** (`22-28-COPY-RULES-RED.txt`, 22:20:25Z, before the script existed): 10 of 11 checks failed. Check 1 ("exit 1") passed only because node couldn't find the module. That's why the FLAG lines are what the test checks.
- **GREEN** (`22-28-COPY-RULES-GREEN.txt`): `bash scripts/tests/check_copy_rules.test.sh` gives 12 of 12 ok. The 12th check (prose in a PHP class constant, which is how CitedAnswer keeps its no-answer copy) was added during GREEN, so it has no recorded RED.
- `node scripts/check_copy_rules.mjs` outputs **`copy rules: 61 files, 270 strings, 0 findings`** and exits 0.
- The plan's planted check works. A temp template with "For residents near you" and `<button>Submit</button>` gives `FLAG <tmp>/bad.html.twig:1 place "near you"` and `FLAG <tmp>/bad.html.twig:2 button "Submit"` and exits 1, so the plan's `! node …` verify exits 0.
- **One real finding, fixed:** `localnodes_import/src/Entity/ImportItem.php:128`, the `search_item_id` base field description, says "entity:node/{nid}:{langcode}, the search_api_item key.". It's developer-only text that no form shows, so it now has a `copy-allow` comment above it. The comment changes no behaviour. On desktop-dev (`fresh3-a11y`, sidecar mode), `DDEV_NETWORK=ddev-fresh3-a11y_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-a11y-built bash scripts/run-phpunit.sh --group phase22 html/modules/custom/localnodes_import` gave **`OK (262 tests, 5977 assertions)`** in 19:01. The script exited 1 only because of deprecation notices, which is its known behaviour.
- **Token parity:** `node scripts/check_token_parity.mjs --nuxt ../localnodes-onboarding/app/assets/css/main.css` gives `RESULT: PASS (20 OK)` and exits 0. The sibling Nuxt path exists.

## Deviations from Plan

### Auto-fixed and ruled

1. **[Orch ruling] Canned AI instead of real Gemini.** Task 1 step 1 said "ask RQ-01's question … real Gemini on DDEV". Per the 2026-11-06 ruling, it used the canned RQ-01 answer with the guard instead. The plan's precondition (22-27 finished) was waived.
2. **[Orch ruling] Ran on desktop-dev `fresh3-a11y`, not the Mac DDEV**, because of the Mac's load. Results were copied back with scp and committed from the Mac.
3. **[Rule 3] `playwright.config.ts` and `global-setup.ts` changed** (not in files_modified). The new specs were added to their projects, and `LN_BROWSER_CHANNEL` was added because desktop-dev has no Google Chrome. The default is still `chrome`, so Mac runs are unchanged.
4. **[Rule 3] Added `tests/a11y/fixtures/canned-ai.ts` and `tests/a11y/helpers/ai-guard.ts`** (not in files_modified), as the ruling asked.
5. **[Rule 1] The plan's second verify command can't pass as written.** It calls `.filter` on each result file, but the files hold axe's full result object, not an array (`TypeError: v.filter is not a function`). It would also count `axe-login-empty.json`, the expected-fail socialblue login page. The check run instead reads `.violations` and covers the `axe-S*` files: 22 files, 0 serious and critical, exit 0.
6. **[Rule 2] The copy check also scans `social_ai_indexing/deepchat_styles` and `src/Citation/CitedAnswer.php`.** These hold the chat placeholder and the no-answer and fallback copy (AI-SPEC E9 "server-owned copy"). It also reads prose class constants, because that's where CitedAnswer keeps its copy.
7. **[Rule 1] ImportItem's developer-only description got a `copy-allow` comment** (see Task 2).

### Process note

- While type-checking on the Mac, `npx tsc --noEmit` found no local TypeScript and fetched the unrelated npm package `tsc@2.0.4` into the npx cache. That was a mistake: it's a package install the plan doesn't allow. Nothing was added to package.json or the lock file. The specs were then checked with `npx --no-install playwright test --list` (37 tests in 8 files parsed) and by the real run.

## Gaps against the truths

- **S1 "populated"** has no separate file. The landing page with imports on it is the S5 populated and paged states (same URL, `/group/<id>/import`). The S1 to S8 axe gate holds for every saved state.
- **S7 'answered' and S8 'loaded' use canned bodies.** The follow-up below confirms them live.
- The DES-01 ordering and contrast truths are backstops (22-30's keyboard and VoiceOver pass). axe's colour-contrast rule found no serious issue in any saved S1 to S8 state.

## Follow-ups after 22-27

- **After 22-27 day 4, run S7 'answered' and S8 'loaded' once against real answers.** That's 1 or 2 chat requests plus one overview, with the canned route turned off and an indexed site with a key. It confirms the canned shape matches the live markup. Two differences to check:
  - The real `/api/deepchat` HTML adds ai_chatbot's message buttons (the copy icon).
  - The agent flow may send a `should_continue: true` step first.

  Logged in deferred-items.md under "From 22-28".
- The desktop Chromium `ERR_NETWORK_CHANGED` flake on the first global-setup visit went away on rerun. It's logged in deferred-items.md.
- The desktop project `fresh3-a11y` is still up, so it can be reused for the live follow-up or by 22-30. Tear it down with `ddev delete -Oy fresh3-a11y` when it's no longer needed.

## Known Stubs

None. The canned bodies are test fixtures by design, recorded from real answers and named as such.

## Threat Flags

None. No new endpoints, auth paths or schema. The saved axe JSON holds DOM from fictional fixture pages only (T-22-78, accepted).

## Self-Check: PASSED

- Files: chat.spec.ts, overview.spec.ts, fixtures/canned-ai.ts, helpers/ai-guard.ts, check_copy_rules.mjs, check_copy_rules.test.sh, a11y/README.md and 22-28-GUARD-PROOF.txt are all present.
- Commits: 9f08032, b4be0c1 and 4ffa19c are all ancestors of HEAD.
