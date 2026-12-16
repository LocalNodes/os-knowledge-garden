---
phase: 23-self-serve-onboarding
plan: 29
subsystem: accessibility (sign-up site and Drupal Phase 23 screens)
tags: [a11y, keyboard, screen-reader-proxy, axe, wcag-2.2, playwright, codex-review]
status: complete
requires:
  - 23-05 (report form, takedown), 23-13 (guide), 23-19 (sign-up form, unsubscribe), 23-20 (/success, onboarding.spec.ts), 23-26 (terms, consent box)
provides:
  - tests/a11y/keyboard-phase23.spec.ts (keyboard-only run over 22 states, plus behaviour and paste checks)
  - tests/a11y/sr-proxy-phase23.spec.ts (tree snapshot and announcement log per state; progress over time; AI key in Chrome's tree)
  - tests/a11y/helpers/onboarding-mocks.ts and tests/a11y/helpers/phase23-states.ts
  - 23-A11Y-EVIDENCE.md (per-state evidence, findings, Codex review, "human pass deferred")
affects: [23-21, 23-22, 23-23, Phase 24]
tech-stack:
  added: []
  patterns:
    - "Phase 23 states live in helpers/phase23-states.ts: persona, checklist row, key-press-only enter(), after() checks"
    - "Password fields are checked in Chrome's own accessibility tree (CDP Accessibility.getFullAXTree); Playwright's ariaSnapshot shows a password field's raw value"
    - "role=alert elements added with their text are logged as alert-shown, next to 22-30's live-region recorder (unchanged)"
    - "A Drupal field's error is named by its field: an id on the message and aria-describedby, as TermsConsent::preRender() and ReportProblemForm::describeError()"
    - "Recorded traces go to /home/dev/executor-runs/23-29/ with --output, outside the repo's test-results/, which every Playwright run empties"
key-files:
  created:
    - tests/a11y/keyboard-phase23.spec.ts
    - tests/a11y/sr-proxy-phase23.spec.ts
    - tests/a11y/helpers/onboarding-mocks.ts
    - tests/a11y/helpers/phase23-states.ts
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-A11Y-EVIDENCE.md
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/focus-*.json, sr-*.yml, sr-*-announcements.json, axe-hover-*.json, axe-report-*.json, axe-takedown-confirmation.json
  modified:
    - tests/a11y/onboarding.spec.ts (mocks moved out; pointer-hover and no-scripts label checks added)
    - tests/a11y/playwright.config.ts (both specs in the onboarding, anonymous and steward projects)
    - html/modules/custom/localnodes_import/js/web.js (Sending… state)
    - html/modules/custom/localnodes_import/src/Form/ReportProblemForm.php (radiogroup role, errors named by field)
    - html/modules/custom/localnodes_import/src/Form/TakedownConfirmForm.php (safe button first)
    - localnodes-onboarding app/app.config.ts, app/assets/css/main.css, app/pages/invite/index.vue, app/components/AppHeader.vue, AiChoiceField.vue, PromoCodeField.vue
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/deferred-items.md
decisions:
  - "Primary button hover and pressed use brand 900 (22-UI-SPEC's primary-strong, the solid-button hover role); this applies the spec and changes no token"
  - "The Nuxt states run against the built server (NUXT_LAUNCH_OPEN=true at build and run), not the dev server: no DevTools tab stops, and the HTML is what ships"
  - "Skip link on the sign-up site not built: it needs words no UI-SPEC row gives (copy rule); proposed to the orchestrator"
  - "F8 (alert plus focus may read twice), F10 (takedown is a page, not a modal) and F2b (sign-up form ids) are proposed edits for the orchestrator, not changed here"
metrics:
  duration: "about 2h20m"
  started: 2026-11-08T16:48:00Z
  completed: 2026-11-08T18:15:00Z
  tasks: 2
  files: 18
estimate:
  tokens: 80000
actuals:
  tokens: 28800
  tasks: 2
  commits: 17
plan_head_before: 6e1181c2aaaee628b6822068783988ff310dd3f6
plan_head_after: c5070e2a719c40acc7f9bbf676aef734d992c45e
---

# Phase 23 Plan 29: Keyboard, screen-reader and accessibility pass Summary

**Every Phase 23 screen state was walked by keyboard alone and recorded through a screen-reader proxy: 16 sign-up site states, 6 Drupal states and the progress page over time. axe now covers the report form and the takedown. A second model (Codex) reviewed the evidence. All 19 findings are closed: 10 fixed, each RED then GREEN with its own commit, and 9 answered in writing. A person's pass is recorded as deferred.**

## What was done

- **Task 1 (tracer):**
  - Moved the sign-up API mocks into `helpers/onboarding-mocks.ts`. `onboarding.spec.ts` still passes its same 26 states (26 passed on the built server before and after).
  - `keyboard-phase23.spec.ts` drives every state with key presses only. Per state it checks:
    - Tab order against DOM order;
    - Shift+Tab in reverse;
    - no trap;
    - focus visible;
    - focus not obscured;
    - focus after a submit.
  - It also checks:
    - the report form's radio group and honeypot;
    - "Sending…";
    - the takedown's safe-button order and Escape;
    - the header logo link;
    - refused code and key focus;
    - paste.
  - axe ran on the report form (empty, error) and the takedown confirmation: 0 serious or critical.
- **Task 2:**
  - `sr-proxy-phase23.spec.ts` saves a tree snapshot and an announcement log per state and checks the checklist's promises:
    - the sent reply once;
    - one polite line per progress step and nothing else;
    - the failure heard once by focus;
    - errors named by their field;
    - the AI key never in Chrome's tree;
    - the guide's 5 steps as an ordered list of h2s.
  - `23-A11Y-EVIDENCE.md` holds:
    - the per-state table;
    - the findings table (F1 to F13, C1 to C5);
    - the Codex section, with a verdict per state;
    - the proposed edits;
    - the line "human pass deferred: …".
- **Tracer gate:** after Task 1's fixes, its verify was re-run in all three projects before Task 2: onboarding 50 passed, Drupal 10 passed.

## Findings and outcomes

| Finding | Outcome | Commit |
|---------|---------|--------|
| (1) Primary hover 3.49:1 (solid and link variants) | fixed: brand 900 on hover and press; 0 issues on 7 hover states | onboarding `4e1da76` |
| (2) /invite Email label missing before hydration | fixed: the input keeps UFormField's id; the no-scripts test passes | onboarding `14b24da` |
| (2b) Same pattern on 8 sign-up form fields | answered: correct after hydration; ids are pinned by 23-19's summary and tests; proposed follow-up | none |
| (3) No "Sending…" on Send report | fixed: "Sending…", the spinner, disabled after the submit event; the held POST still carried the reason | `9e56828` |
| (4) socialblue nav `listitem` | answered: theme-wide, recorded; scans scoped as 23-13 and 23-26 | none |
| (5) /success rows 4 to 7 passes | answered: done, no defect (focus on the alert and h1; one polite line per step) | none |
| F6 Field under the sticky header on Shift+Tab (2.4.11) | fixed: scroll margin on controls | onboarding `3154f48` |
| F7 `aria-allowed-attr` critical on the report fieldset | fixed: role=radiogroup | `ae0876d` |
| F9 Takedown destructive button first | fixed | `2ce87c5` |
| F11 Report errors not named by their field | fixed: aria-describedby to the message | `8918e84` |
| F8, F10, F12, F13 | answered in the evidence (F8 and F10 as proposed spec edits) | none |
| C1 (Codex) Logo link inside a link, first named "Nuxt UI" | fixed | onboarding `1678ba1` |
| C2 (Codex) No skip link | answered: needs copy no UI-SPEC row has; proposed to the orchestrator | none |
| C3, C4 (Codex) Refused code or key not heard; focus lost to the page | fixed | onboarding `9e49070` |
| C5 (Codex) Evidence limits | answered: paste checks added (`8476687`), descriptions covered, axe incomplete reviewed | none |

## Commits

fresh3 (main, not pushed):
- `7fc4d05` refactor: mocks to helpers/onboarding-mocks.ts.
- `e05e6a9` test: the keyboard run plus the hover, label and Sending checks (RED).
- `9e56828` fix: Sending… state.
- `ae0876d` fix: radiogroup role on the report reasons.
- `2ce87c5` fix: takedown safe button first.
- `0bde7dc` test: the screen-reader proxy (RED on the report errors).
- `8918e84` fix: report errors named by their field.
- `ab38fa8` test: the Codex findings (RED).
- `8476687` test: paste checks.
- `c5070e2` test: onboarding.spec comment.
- One docs commit: this summary and the evidence.

localnodes-onboarding (`lane/phase-23`, push URL `no_push`, not pushed):
- `4e1da76` fix: hover colours (finding 1).
- `14b24da` fix: /invite label (finding 2).
- `3154f48` fix: scroll margin (2.4.11).
- `1678ba1` fix: header logo link (C1).
- `9e49070` fix: refused code or key focus (C3, C4).

`actuals.commits` (17) is `git rev-list --count 6e1181c..HEAD` in fresh3, measured with this summary's own docs commit on HEAD; `plan_head_after` is the last task commit before it (`c5070e2`). Six of those are orchestrator commits that landed on the lane's main meanwhile (`6309479`, `2e31d01`, `2897635`, `3d863d0`, `617ed77`, `85e753c`). 23-29's own fresh3 commits number 11 (10 task commits plus the docs commit); the 5 onboarding commits are outside that count.

## Verification

- **Sign-up site:**
  - vitest 1327 passed in 37 files (baseline 1327);
  - `npm run build` exit 0;
  - `npm run check:claims` PASS;
  - `npm run typecheck`: 35 errors, the baseline. None of them are in the files changed here.
- **Playwright final recorded runs:**
  - onboarding project: 71 passed, 17 skipped;
  - anonymous and steward projects (keyboard, sr-proxy, guide, terms): 23 passed, 91 skipped;
  - server AI guard: 1 attempted, 1 denied, 0 reached.
- **Plan verify, Task 2:**
  - the evidence grep holds: "human pass deferred" and "Second-model review (Codex)" are present, and no FAIL or OPEN row;
  - both specs pass.
- **PHPUnit (Drupal code changed):**
  - `localnodes_import/tests`: OK, 297 tests, 7369 assertions;
  - `localnodes_platform/tests`: OK, 188 tests, 4495 assertions (baseline 188).
  - Each run exits 1 only from deprecation notices: 8 distinct messages in platform, 4 in import. The brief's "36 known deprecations" count was not reproduced with that method.

## Deviations from Plan

1. **[Rule 3, harness] Built server for the Nuxt states.** The states ran on `node .output/server/index.mjs`, built and run with `NUXT_LAUNCH_OPEN=true`, not on the dev server. The dev server's DevTools would add Tab stops. The launch flag is read when the server is built, so a build without it redirects /onboarding.
2. **[Rule 3, harness] The lane's AI deny.**
   - The a11y global setup refuses to run without the deny. So a gitignored `html/sites/default/settings.local.php` switched it on for the runs, and global-setup enabled `localnodes_a11y_ai_guard`.
   - Both were removed after the runs: the module uninstalled, the file deleted, `drush cr`.
   - The lane was not reinstalled. The a11y seed fixtures (personas, "A11y Garden", Source box Topics 37 and 38) stay in the lane's DB.
3. **[Rule 2] New file `helpers/phase23-states.ts`.** Not in `files_modified`. It holds the states both specs share, because a spec can't import another spec.
4. **[Rule 2] Paste checks, header test, hover and no-scripts checks.** They were added to `onboarding.spec.ts` and `keyboard-phase23.spec.ts` to make findings 1, 2 and C1 to C5 testable.
5. **Harness facts, recorded but not findings:**
   - Reka checks a radio on an arrow key only while the key is down, so the spec holds the key for 60 ms.
   - Playwright's `ariaSnapshot()` shows a password field's raw value, so the key check uses Chrome's tree.
6. **Traces re-recorded.** A later `-g paste` run without `--output` emptied the repo's `test-results/`, which held the first recorded runs. The final recordings live at `/home/dev/executor-runs/23-29/{onboarding,drupal}` (197 MB), outside the repo.
7. **Codex saw the pre-fix evidence for C1, C3 and C4.** Its verdicts are on the recording before those fixes. The tables come from the final run.

## Known Stubs

None.

## Threat Flags

None. No new endpoint. The report form's JS changes only the button. The `describeError` pre-render prints the form's own message with `@` escaping.

## Hand-offs

**Orchestrator (decisions):**
- C2: the sign-up site has no skip link, which needs a copy row before it can be built.
- F8: the alert with role="alert" also takes focus and may be read twice. Proposal: drop role="alert" and keep focus.
- F10: the takedown is a page. Proposal: reword UI-SPEC row 11 and section 11.
- F2b: a follow-up to drop the explicit ids on the sign-up form's 8 fields.
- deferred-items.md now has three Phase 22 form items:
  - errors not named by their field;
  - two error summaries;
  - the summary's aria-labelledby on a plain div.
- Carry "human pass deferred" to Phase 24's outside organizer. A ROADMAP note is needed, and the orchestrator owns it.

**23-22 (dry run and recording):**
- The person's keyboard and screen-reader pass is not done in Phase 23 (deferred to Phase 24). Don't ask Tom.
- What only that pass can judge:
  - whether the failure and expired alerts read twice (F8);
  - the two Drupal error summaries (F12);
  - verbosity;
  - the timing of the progress lines.
- On a dry-run site, the report button reads "Sending…" for the length of the POST.

**23-23 (terms and lawyer review):** nothing new. No copy changed.

**23-21 (runbook):** to rerun these checks, use the commands under "How it was run" in 23-A11Y-EVIDENCE.md.
- Build the sign-up site with `NUXT_LAUNCH_OPEN=true` for the Nuxt states.
- The Drupal lane needs the two settings.local.php lines from tests/a11y/README.md.

STATE.md, ROADMAP.md and REQUIREMENTS.md are untouched, and no `state.*` verb was run.

## Self-Check: PASSED

- The two specs, the two new helpers and 23-A11Y-EVIDENCE.md exist; 68 focus and sr files are in `a11y/`.
- The 10 fresh3 commits are ancestors of HEAD; the 5 onboarding commits are ancestors of `lane/phase-23`, whose tree is clean.
