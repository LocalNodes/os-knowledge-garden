---
phase: 22-document-importer-cited-group-answers
plan: 11
subsystem: testing
tags: [playwright, axe-core, accessibility, wcag22, drush, open-social]

requires:
  - phase: 22-02
    provides: "Local DDEV site serving https://fresh3.ddev.site/user/login with a trusted cert"
provides:
  - "Rerunnable axe-core Playwright harness: npx playwright test -c tests/a11y/playwright.config.ts (or npm run test:a11y)"
  - "checkA11y(page, screen, state) helper: WCAG 2.2 AA tags, full results JSON in the phase a11y/ folder, fails on serious/critical"
  - "Idempotent persona seed: fictional a11y-steward (group manager) and a11y-member in flexible group 'A11y Garden'; LN_GROUP exported to specs"
  - "anonymous / steward / member Playwright projects with gitignored storageState"
affects: [22-20, 22-23, 22-24, 22-25, 22-27, 22-28, accessibility-gate]

actuals:
  tokens: 4000      # chars/4 over authored files + lockfile diff; the generated 171 KB axe results JSON (~43k) is excluded
  tasks: 2
  commits: 1
plan_head_before: d4220f1d313bac9528a5868b470fafdcd2c80d65
plan_head_after: ff3632234b462f7ab322bebac386e45d828b80b3

tech-stack:
  added: ["@playwright/test 1.63.0 (dev, exact pin)", "@axe-core/playwright 4.13.0 (dev, exact pin; pulls axe-core ~4.13.0)"]
  patterns:
    - "Personas are Playwright projects; each new spec's file name goes into ANONYMOUS_SPECS, STEWARD_SPECS or MEMBER_SPECS in playwright.config.ts"
    - "Fixture data comes from idempotent drush php:script seeds that print machine-readable KEY=value lines"
    - "A pre-existing violation on a non-Phase-22 page is kept as a separate test.fail() test, so the harness proof stays a real pass"

key-files:
  created:
    - tests/a11y/playwright.config.ts
    - tests/a11y/global-setup.ts
    - tests/a11y/seed.php
    - tests/a11y/helpers/axe.ts
    - tests/a11y/smoke.spec.ts
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-login-empty.json
  modified:
    - package.json
    - package-lock.json
    - .gitignore
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md
    - .planning/WINDOWS.md

key-decisions:
  - "Stayed on the planned pins (@playwright/test 1.63.0, @axe-core/playwright 4.13.0); the pre-approved fallback (1.64.1 / 4.14.0) was not needed because Playwright 1.63 drove the installed Chrome 155 without error"
  - "Specs map to persona projects by explicit file-name lists in playwright.config.ts, because later plans name specs by screen (upload.spec.ts, status.spec.ts) and say which project each runs in"
  - "Smoke split into a must-pass harness test and a test.fail() axe test, so a broken seed or login page can't hide behind the expected failure"
  - "The playwright-core 1.64.1 that npm hoisted for @axe-core/playwright's peer range is left alone: it is types-only for that package, inside the pre-approved fallback set, and npm audit signatures verifies it"

patterns-established:
  - "checkA11y(page, screen, state) writes a11y/axe-<screen>-<state>.json in the phase folder for every checked state"
  - "global-setup.ts sets process.env.LN_GROUP; specs read it for group URLs"

requirements-completed: [DES-01]

coverage:
  - id: D1
    description: "Rerunnable axe harness: config on installed Chrome with one worker, persona seeding and sessions, shared checkA11y helper, login smoke"
    requirement: DES-01
    verification:
      - kind: automated_ui
        ref: "npx playwright test -c tests/a11y/playwright.config.ts smoke.spec.ts (exit 0; JSON reporter stats expected=2 unexpected=0)"
        status: pass
      - kind: other
        ref: "npm test (vitest: 1 file, 1 test passed; no spec picked up)"
        status: pass
      - kind: other
        ref: "test -f .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-login-empty.json"
        status: pass
      - kind: other
        ref: "git check-ignore tests/a11y/.auth/steward.json (exit 0)"
        status: pass
    human_judgment: false
  - id: D2
    description: "Exact-pinned devDependencies installed only after the package-legitimacy gate"
    requirement: DES-01
    verification:
      - kind: manual_procedural
        ref: "Task 1 checkpoint: Tom approved @playwright/test@1.63.0 @axe-core/playwright@4.13.0"
        status: pass
      - kind: other
        ref: "npm audit signatures (58 packages verified registry signatures, 29 verified attestations)"
        status: pass
    human_judgment: false

duration: 10min
completed: 2026-11-04
status: complete
---

# Phase 22 Plan 11: Accessibility harness (axe-core + Playwright) Summary

**An axe-core Playwright harness that any session reruns with one command against the local DDEV site, on the installed Google Chrome with one worker. It seeds two fictional personas and a group idempotently and saves WCAG 2.2 AA results into the phase folder. It's proven on the login page, which turned out to have 5 serious or critical violations from before Phase 22 (3 of them in the DeepChat widget).**

## Performance

- **Duration:** about 10 min for Task 2 (Task 1 was the human legitimacy gate, run by the previous agent)
- **Started:** 2026-11-05T00:40:00Z (Task 2)
- **Completed:** 2026-11-05T00:50:10Z
- **Tasks:** 2 of 2
- **Files modified:** 9 in the task commit, plus deferred-items.md and WINDOWS.md

## Pin outcome

Stayed on the **planned pair, @playwright/test 1.63.0 and @axe-core/playwright 4.13.0**. The fallback (1.64.1 / 4.14.0) wasn't needed: Playwright 1.63 launched the installed Google Chrome through `channel: 'chrome'` with no errors. The saved results JSON records `HeadlessChrome/155.0.0.0` and axe-core `4.13.0`. No browser was downloaded.

## Accomplishments

- `npm install --save-dev --save-exact` added only the two approved packages. package.json pins `"@playwright/test": "1.63.0"` and `"@axe-core/playwright": "4.13.0"`, and adds the script `test:a11y`. Nothing else changed in package.json.
- `tests/a11y/playwright.config.ts` sets baseURL from `LN_BASE_URL` (default `https://fresh3.ddev.site`), `channel: 'chrome'`, headless, `workers: 1`, `ignoreHTTPSErrors`, with traces, video and screenshots off. It has three projects: `anonymous`, plus `steward` and `member`, each with a storageState under `tests/a11y/.auth/`.
- `tests/a11y/seed.php` is run with `ddev drush php:script`. It creates `a11y-steward` ("Juniper Steward", group manager) and `a11y-member` ("Rowan Member", plain member) with the `verified` role, and the flexible group "A11y Garden" (community visibility, direct join). Then it prints `LN_GROUP=<id>`. After four runs there was still 1 group and 2 users, with memberships unchanged (group id 2 on this site).
- `tests/a11y/global-setup.ts` runs the seed, gets a `drush uli` link for each persona, visits it in Chrome and checks for a Drupal session cookie. It saves the storageState and exports `LN_GROUP`. The browser closes in a `finally` block, so no process is left running.
- `tests/a11y/helpers/axe.ts` provides `checkA11y(page, screen, state)`. It runs the tags `wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa` and writes the full results to `a11y/axe-<screen>-<state>.json`. It asserts an empty list of serious and critical violations, reporting each one's id, impact, help text and targets.
- `.gitignore` now covers `tests/a11y/.auth/`, `test-results/` and `playwright-report/`.

## Task Commits

1. **Task 1: Package legitimacy gate** - no commit (checkpoint; Tom approved both exact versions)
2. **Task 2: Install, configure, seed personas and prove the harness on the login page** - `ff36322` (feat)

**Plan metadata:** recorded in the docs(22-11) commit that follows this SUMMARY

## Files Created/Modified

- `package.json`, `package-lock.json` - two exact-pinned devDependencies and the `test:a11y` script
- `.gitignore` - entries for persona sessions and Playwright output
- `tests/a11y/playwright.config.ts` - harness config and persona projects
- `tests/a11y/global-setup.ts` - seeding, one-time logins, storageState, `LN_GROUP`
- `tests/a11y/seed.php` - idempotent fictional personas and group
- `tests/a11y/helpers/axe.ts` - `checkA11y()`
- `tests/a11y/smoke.spec.ts` - login harness test, plus the expected-fail axe test
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/axe-login-empty.json` - first saved axe results
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/deferred-items.md` - pre-existing violations and the vitest-tree advisories
- `.planning/WINDOWS.md` - skipped-test entry for the `test.fail()`

## Pre-existing login page violations (not a Phase 22 screen)

axe-core 4.13.0, WCAG 2.2 AA tags, on `/user/login` as an anonymous visitor, 2026-11-04:

| Impact | Rule | Targets | Source |
|--------|------|---------|--------|
| critical | button-name | `.chat-dropdown-button` | DeepChat widget (ai_deepchat) |
| serious | aria-command-name | `#chat-element`, `.input-button` | DeepChat widget |
| serious | nested-interactive | `.ai-deepchat--header` | DeepChat widget |
| serious | color-contrast | `.button--small`, `#edit-submit`, intro paragraphs | socialblue |
| serious | listitem | `.nav > li:nth-child(1)`, `.expanded` | socialblue main nav |

## Decisions Made

See `key-decisions` in the frontmatter. The project mapping matters most for later plans: to run a new spec as the steward, add its file name to `STEWARD_SPECS` in `playwright.config.ts`, and likewise `MEMBER_SPECS` or `ANONYMOUS_SPECS`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] Login form locator**
- **Found during:** Task 2, first smoke run
- **Issue:** The first smoke run looked for `form#user-login-form`. Open Social renders the form as `form#social-user-login-form`.
- **Fix:** The test now asserts the h1 "Log in" by role and `form#social-user-login-form`.
- **Files modified:** tests/a11y/smoke.spec.ts
- **Committed in:** ff36322

**2. [Rule 2 - Correctness] Smoke split into two tests instead of one `test.fail()` assertion**
- **Found during:** Task 2
- **Issue:** Playwright's `test.fail()` marks a whole test. Marking the only smoke test would let a broken seed, missing `LN_GROUP` or missing login page pass as "expected to fail".
- **Fix:** Test 1 (login renders, `LN_GROUP` set) must pass. Test 2 runs only `checkA11y` and is marked `test.fail()`, with a comment listing the violations. If they get fixed, Playwright reports an unexpected pass. The list reporter therefore prints "2 passed" rather than the plan's literal "1 passed / 1 expected to fail". The JSON reporter shows the intent is met: `expected=2, unexpected=0`, and the axe test reports `expectedStatus=failed status=expected`.
- **Files modified:** tests/a11y/smoke.spec.ts
- **Committed in:** ff36322

**3. [Rule 3 - Blocking] storageState paths made absolute**
- **Issue:** Relative storageState strings depend on the directory the run starts from, so the paths are now built from the config file's own location.
- **Fix:** `join(dirname(fileURLToPath(import.meta.url)), '.auth', …)`.
- **Committed in:** ff36322

**Additions beyond the plan:** an `anonymous` project for the smoke spec, besides steward and member (the smoke test runs signed out); the `verified` role on both personas, which real Open Social members have; and fictional profile first and last names.

---

**Total deviations:** 3 auto-fixed (1 bug, 1 correctness, 1 blocking)
**Impact on plan:** No scope creep. The harness proof is stricter than planned.

## Issues Encountered

- npm hoisted a second `playwright-core` (1.64.1, top level) to satisfy `@axe-core/playwright`'s peer range `>= 1.0.0`, next to `playwright/node_modules/playwright-core@1.63.0`. `@axe-core/playwright` only requires `axe-core` at runtime, and `npx playwright` resolves to `@playwright/test` 1.63.0. 1.64.1 is in the pre-approved fallback set. Left as is (no `overrides`, per "leave everything else alone").
- `npm audit` lists 8 advisories, all in the existing vitest tree. They're logged in deferred-items.md and out of scope.
- npm blocked install scripts for esbuild and fsevents (both vitest-tree, pre-existing). vitest still passes.
- Global setup takes about 30s, mostly the three `ddev drush` calls.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: supply-chain (T-22-SC) | package-lock.json | Unplanned hoisted `playwright-core@1.64.1` (peer auto-install). `npm audit signatures`: 58 packages with verified registry signatures, 29 with verified attestations. It's dev-only and never in the image. |
| threat_flag: session-files (T-22-27) | tests/a11y/.auth/*.json | Mitigated: gitignored (`git check-ignore` exit 0). They hold sessions for local fixture users only. |

## Known Stubs

- `tests/a11y/smoke.spec.ts:13` - the login axe test is `test.fail()` because of the 5 pre-existing violations above. It's also in `.planning/WINDOWS.md` (kind skipped-test).
- `STEWARD_SPECS` and `MEMBER_SPECS` in `playwright.config.ts` are empty on purpose. The screen plans add their own spec names.

## User Setup Required

None. The harness uses the installed Google Chrome and the local DDEV site.

## Next Phase Readiness

- Screen plans (22-20, 22-23 to 22-25, 22-27, 22-28) can add `*.spec.ts` files, list them under their persona project and call `checkA11y(page, '<screen>', '<state>')`.
- **Heads-up for 22-28:** `chat.spec.ts` checks the DeepChat widget's 'closed' state. On 2026-11-04 that widget already fails axe with `button-name` (critical) on `.chat-dropdown-button`, `aria-command-name` on `#chat-element` and `.input-button`, and `nested-interactive` on `.ai-deepchat--header`. 22-28 has to fix these, or its gate fails.
- The socialblue `color-contrast` (`#edit-submit`, `.button--small`) and `listitem` violations may also show up on Phase 22 pages that use the same header and buttons. The Part 1 token overrides should cover the contrast one.

---
*Phase: 22-document-importer-cited-group-answers*
*Completed: 2026-11-04*

## Self-Check: PASSED
