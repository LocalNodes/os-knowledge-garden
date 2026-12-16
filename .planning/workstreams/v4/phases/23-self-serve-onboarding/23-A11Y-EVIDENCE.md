# Phase 23 accessibility evidence (23-29)

Recorded 2026-11-08 on desktop-dev. Plan: 23-29-PLAN.md (D-24, ROADMAP SC9).

What this is: a keyboard-only browser run and a screen-reader proxy over every Phase 23 screen
state, kept as traces, videos, focus orders, accessibility-tree snapshots and announcement logs;
axe on the two screens no earlier plan scanned; a second model's review of that evidence; and
every finding fixed or answered. A person's keyboard and screen-reader pass was not done (last
section).

## How it was run

- **Sign-up site (Nuxt):** the built server, not the dev server, so Nuxt DevTools is not on the
  page and the HTML is what ships. `NUXT_LAUNCH_OPEN=true npm run build`, then
  `NUXT_LAUNCH_OPEN=true PORT=3000 node .output/server/index.mjs` in `localnodes-onboarding`
  (branch `lane/phase-23`). No Stripe, Resend, Upstash, Gemini, OpenRouter, Coolify or GitHub
  key; every sign-up API the browser calls is answered by `tests/a11y/helpers/onboarding-mocks.ts`.
- **Drupal pages:** the `fresh3-p23` DDEV lane (`http://fresh3-p23.ddev.site:33000`), not
  reinstalled. The a11y harness's server-side AI deny was switched on for the runs (a gitignored
  `settings.local.php`); the teardown counted 1 AI call attempted, 1 denied, 0 reached.
- **Specs:** `tests/a11y/keyboard-phase23.spec.ts` (Task 1) and `tests/a11y/sr-proxy-phase23.spec.ts`
  (Task 2), over the states in `tests/a11y/helpers/phase23-states.ts`, in the `onboarding`,
  `anonymous` and `steward` projects. `tests/a11y/onboarding.spec.ts` (23-20's axe states) also
  gained a pointer-hover contrast check and a no-scripts label check.
- **Final recorded runs** (after every fix; `LN_RECORD=1`, trace and video per test, Chromium 1243
  headless, 1280x900, reduced motion):
  - `--project onboarding` with the onboarding, keyboard and sr-proxy specs: **71 passed**, 17
    skipped (the Drupal states and the report-form paste check, which belong to other projects).
  - `--project anonymous --project steward` with the keyboard, sr-proxy, guide and terms specs:
    **23 passed**, 91 skipped (the Nuxt states).
  - Traces and videos stay on desktop-dev under `/home/dev/executor-runs/23-29/onboarding/` and
    `/home/dev/executor-runs/23-29/drupal/` (197 MB). They are outside the repo, not in git, and not
    under the repo's `test-results/`, which every Playwright run empties.
- **Rerun:**

  ```
  NUXT_LAUNCH_OPEN=true PORT=3000 node ../localnodes-onboarding/.output/server/index.mjs &
  LN_RECORD=1 LN_BROWSER_CHANNEL=chromium npx --no-install playwright test -c tests/a11y/playwright.config.ts \
    onboarding.spec.ts keyboard-phase23.spec.ts sr-proxy-phase23.spec.ts --project onboarding \
    --output=/home/dev/executor-runs/23-29/onboarding
  LN_RECORD=1 LN_BASE_URL=http://fresh3-p23.ddev.site:33000 LN_BROWSER_CHANNEL=chromium \
    npx --no-install playwright test -c tests/a11y/playwright.config.ts \
    keyboard-phase23.spec.ts sr-proxy-phase23.spec.ts --project anonymous --project steward \
    --output=/home/dev/executor-runs/23-29/drupal
  ```

### What each check means

- **Keyboard:** from the top of the page, Tab until focus comes back round; then Shift+Tab from the
  end. Pass means: every visible interactive element is reached, in DOM order; Shift+Tab walks the
  same stops in reverse; no trap; every stop's focused style differs from its unfocused style; and
  every stop is on screen and not wholly under another element (WCAG 2.4.11). The state itself is
  reached with key presses only (Tab, Shift+Tab, Enter, Space, arrow keys, Escape). Opening a page
  by its address, the mocked API answers and the sign-up form's invited details are set without
  keys. The focus order is `a11y/focus-<state>.json`.
- **Screen-reader proxy:** Playwright's tree snapshot (`a11y/sr-<state>.yml`) and an announcement
  log (`a11y/sr-<state>-announcements.json`). The log is 22-30's recorder
  (`helpers/live-regions.ts`, unchanged): live-region changes and focus moves. It also records
  role="alert" elements added with their text ("alert-shown"). Browsers fire an alert event for
  those, and 22-30's recorder only sees changes inside a region. The AI key check reads Chrome's own
  accessibility tree through CDP. Playwright's snapshot shows a password field's raw value; Chrome
  masks it.
- **axe:** WCAG 2.2 AA tags, zero serious or critical. Drupal scans are scoped to the page's own
  region (finding F4).

## Per screen and state

Trace paths are relative to `/home/dev/executor-runs/23-29/` on desktop-dev. File paths in
the other columns are relative to this phase folder. Row = 23-UI-SPEC accessibility checklist row
(the unsubscribe page has no numbered row; it is the "Unsubscribe page" table above it).

| State | Row | Keyboard | Trace | Tree snapshot | Announced (live region or alert) | axe |
|-------|-----|----------|-------|---------------|----------------------------------|-----|
| invite-empty | 1 | pass: 14 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; opened by address, focus at the top | `onboarding/keyboard-phase23-keyboard--acbe6-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-invite-empty.yml` | no live-region change | `a11y/axe-invite-empty.json` (0 serious or critical) |
| invite-error | 1 | pass: 15 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: div "Fix these to continueThis isn't an email" | `onboarding/keyboard-phase23-keyboard--dae7f-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-invite-error.yml` | no live-region change | `a11y/axe-invite-error-address.json` (0 serious or critical) |
| invite-sent | 1 | pass: 13 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: h2 "Check your email" | `onboarding/keyboard-phase23-keyboard--813b0-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-invite-sent.yml` | live: "If this address is invited, we've sent a sign-in link. It works once, " | `a11y/axe-invite-sent.json` (0 serious or critical) |
| verify-ready | 2 | pass: 12 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; opened by address, focus at the top | `onboarding/keyboard-phase23-keyboard--5ea83-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-verify-ready.yml` | no live-region change | `a11y/axe-verify-ready.json` (0 serious or critical) |
| verify-expired | 2 | pass: 12 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: div "This link has expired or was already use" | `onboarding/keyboard-phase23-keyboard--a32d5-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-verify-expired.yml` | alert-shown: "This link has expired or was already used. Ask for a new one." | `a11y/axe-verify-expired.json` (0 serious or critical) |
| onboarding-full | 3 | pass: 11 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; opened by address, focus at the top | `onboarding/keyboard-phase23-keyboard--acfa5-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-onboarding-full.yml` | no live-region change | `a11y/axe-onboarding-full.json` (0 serious or critical) |
| signup-page-types | 3 | pass: 31 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: input "" | `onboarding/keyboard-phase23-keyboard--3dd71-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-signup-page-types.yml` | live: "Available" ; live: "5 page types suggested. You can edit them." | `a11y/axe-onboarding-filled.json` (0 serious or critical) |
| signup-key-checked | 3 | pass: 22 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: button "Replace key" | `onboarding/keyboard-phase23-keyboard--4abb6-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-signup-key-checked.yml` | live: "Key checked." | `a11y/axe-onboarding-key-checked.json` (0 serious or critical) |
| signup-code-error | 3 | pass: 21 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: input "" | `onboarding/keyboard-phase23-keyboard--603bb-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-signup-code-error.yml` | no live-region change | `a11y/axe-onboarding-code-error.json` (0 serious or critical) |
| signup-error | 3 | pass: 22 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: div "Fix these to continueEnter a name for yo" | `onboarding/keyboard-phase23-keyboard--13a64-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-signup-error.yml` | no live-region change | `a11y/axe-onboarding-error-summary.json` (0 serious or critical) |
| success-progress | 4 | pass: 11 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; opened by address, focus at the top | `onboarding/keyboard-phase23-keyboard--3c284-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-success-progress.yml` | live: "Setting up your server." | `a11y/axe-success-progress.json` (0 serious or critical) |
| success-no-session | 4 | pass: 12 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; opened by address, focus at the top | `onboarding/keyboard-phase23-keyboard--c2858-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-success-no-session.yml` | no live-region change | `a11y/axe-success-no-session.json` (0 serious or critical) |
| success-failed | 5 | pass: 12 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: div "Setting up your site didn't finish. You " | `onboarding/keyboard-phase23-keyboard--1601e-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-success-failed.yml` | alert-shown: "Setting up your site didn't finish. You haven't been charged.We couldn" | `a11y/axe-success-failed.json` (0 serious or critical) |
| success-stopped | 6 | pass: 12 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: h1 "We Couldn't Set Up Your Site" | `onboarding/keyboard-phase23-keyboard--babb5-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-success-stopped.yml` | alert-shown: "We couldn't set up your site. You weren't charged, and we've removed y" | `a11y/axe-success-stopped.json` (0 serious or critical) |
| success-welcome | 7 | pass: 13 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: h1 "Your Community's Site Is Ready" | `onboarding/keyboard-phase23-keyboard--880b6-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-success-welcome.yml` | live: "Your site is ready." | `a11y/axe-success-welcome.json` (0 serious or critical) |
| unsubscribe-default | 1 | pass: 12 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; opened by address, focus at the top | `onboarding/keyboard-phase23-keyboard--2c2ef-order-focus-visible-no-trap-onboarding/trace.zip` | `a11y/sr-unsubscribe-default.yml` | no live-region change | `a11y/axe-unsubscribe-default.json` (0 serious or critical) |
| guide | 8 | pass: 13 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; opened by address, focus at the top | `drupal/keyboard-phase23-keyboard--4e2fb-order-focus-visible-no-trap-steward/trace.zip` | `a11y/sr-guide.yml` | no live-region change | `a11y/axe-guide-default.json` (0 serious or critical) |
| terms | 9 | pass: 11 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; opened by address, focus at the top | `drupal/keyboard-phase23-keyboard--e3bc2-order-focus-visible-no-trap-anonymous/trace.zip` | `a11y/sr-terms.yml` | no live-region change | `a11y/axe-terms-default.json` (0 serious or critical) |
| register-consent-error | 9 | pass: 21 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: div "Error message 2 errors have been found: " | `drupal/keyboard-phase23-keyboard--16d2d-order-focus-visible-no-trap-anonymous/trace.zip` | `a11y/sr-register-consent-error.yml` | no live-region change | `a11y/axe-register-consent-error.json` (0 serious or critical) |
| report-form | 10 | pass: 14 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; opened by address, focus at the top | `drupal/keyboard-phase23-keyboard--eb6cf-order-focus-visible-no-trap-anonymous/trace.zip` | `a11y/sr-report-form.yml` | no live-region change | `a11y/axe-report-empty.json` (0 serious or critical) |
| report-error | 10 | pass: 21 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: div "Fix these to continue Choose what the pr" | `drupal/keyboard-phase23-keyboard--b7c28-order-focus-visible-no-trap-anonymous/trace.zip` | `a11y/sr-report-error.yml` | no live-region change | `a11y/axe-report-error.json` (0 serious or critical) |
| takedown | 11 | pass: 14 stops in DOM order, Shift+Tab reverse, no trap, focus visible on all; focus after the key press that made the state: a "Keep page published" | `drupal/keyboard-phase23-keyboard--2347c-order-focus-visible-no-trap-steward/trace.zip` | `a11y/sr-takedown.yml` | no live-region change | `a11y/axe-takedown-confirmation.json` (0 serious or critical) |
| success-progress-steps | 4 | n/a (same page as success-progress) | `onboarding/sr-proxy-phase23-screen-re-ebc27-ed-once-and-nothing-else-is-onboarding/trace.zip` | `a11y/sr-success-progress-steps.yml` | live: "Setting up your server." ; live: "Installing your site." (six status replies: triggered, provisioning twice, installing, creating_user, sending_email; one line per step change, nothing else) | n/a |

Also checked, each in its own test:
- **Header (C1):** one logo link, named "LocalNodes home", with no link inside a link.
- **Refused code and key (C3, C4):** a refused code or key moves focus to its field, whose
  description carries the message. A checked key moves focus to "Replace key".
- **Paste:** see C5.
- **Report form, keyboard:** the four reasons are one Tab stop, and the arrow keys move inside the
  group. Details, Your email and Send report follow, and the honeypot is never reached.
- **Report form, "Sending…":** see F3.
- **Takedown:** "Keep page published" has focus when the page opens and comes before "Unpublish this
  page" in the Tab order. Escape goes back to the page and leaves it published.
- **AI key:** a password field while it is typed. The key is not in Chrome's accessibility tree,
  before or after "Key checked".
- **Guide:** an ordered list of 5 steps, each with an h2.
- **Errors named by their field:** invite Email, sign-up Community name, register consent box,
  report Your email and the report reasons' radiogroup all carry their message in their
  accessible description.
- **Pointer hover:** every button and link on 7 sign-up site states keeps 4.5:1 under the pointer
  (`a11y/axe-hover-*.json`). See F1.
- **Before scripts:** /invite's Email field has its label in the server HTML. See F2.

## Findings

Each finding names the screen and the 23-UI-SPEC accessibility checklist row it touches.
Sign-up site commits are in `localnodes-onboarding` on `lane/phase-23`; Drupal commits are in fresh3.
Every fix was RED in a committed test first (fresh3 `e05e6a9`, `0bde7dc` and `ab38fa8`).

| # | Screen | 23-UI-SPEC row | Finding | Status |
|---|--------|----------------|---------|--------|
| F1 | Every primary button on the sign-up site (invite, link page, sign-up, failure, welcome, unsubscribe, header "Get early access") | 1 to 7, unsubscribe (22-UI-SPEC Part 5 contrast) | Under the pointer, Nuxt UI's solid primary is `hover:bg-primary/75` (white on `#5191ae`, 3.49:1) and the link variant ("Replace key") `hover:text-primary/75` (3.49:1). 23-19 deferred item. | fixed in onboarding `4e1da76`: hover and pressed use brand 900, the primary-strong role 22-UI-SPEC gives solid-button hover. 0 contrast issues on 7 hover states |
| F2 | Invite entry (/invite) | 1 | The server HTML had `<label for="v-0-1">` against `id="invite-email"`, so before hydration (or with scripts off) the Email field had no label. 23-20 hand-off. | fixed in onboarding `14b24da`: the input keeps UFormField's own id. The summary link and focus read it from the input. The no-scripts test passes |
| F2b | Sign-up (/onboarding) | 3 | The same pattern on 8 fields (community-name, signup-email, community-description, page-type-N, page-type-new, ai-key, promo-code). Their server HTML has the same mismatched `for` until hydration. After hydration every label is right (tree snapshots, axe). | fixed in 23-39: onboarding `043060e` (the 8 fields keep UFormField's ids; the error summary links by field name; no-scripts test on a second server with a loopback Upstash stub). Earlier: answered (2026-11-08): these ids are the error summary's anchors and focus targets, and 23-19's unit tests pin them, so the /invite fix (drop the id) is a cross-component refactor of 23-19's form. The id-keeping fix would replace UFormField's label markup, a 22-UI-SPEC size and weight question. Proposed for the orchestrator as a follow-up (see "Proposed edits"). The label is correct once scripts run |
| F3 | Report a problem | 10 | No "Sending…" state on Send report (23-05 D5; UI-SPEC section 10 "Sending"). | fixed in `9e56828`: "Sending…", the importer's spinner, and disabled after the submit event. The held POST still carried the chosen reason |
| F4 | Every Drupal page (guide, terms, register, report, takedown) | 8 to 11 | socialblue's main navigation: axe `listitem` (serious) on `ul[role=navigation] > li`, theme-wide since 22-11. | answered (2026-11-08): a theme violation on every page, not a Phase 23 screen's. Recorded, not fixed (the plan does not change the theme). Scans are scoped to the page's own region, as 23-13 and 23-26 did. Owner: a 22.1 theme todo (orchestrator) |
| F5 | Progress, failure, stopped, welcome (/success) | 4 to 7 | Keyboard and screen-reader passes for rows 4 to 7 were not done (23-20 hand-off). | answered (2026-11-08): done here, no defect found. The keyboard pass covers progress, empty, failed, stopped and welcome. Focus lands on the alert (failed) and the h1 (stopped, welcome). Progress announces one polite line per step change and nothing else. The failure reason is heard once by focus. See F8 |
| F6 | Sign-up (/onboarding), page types | 3 | Shift+Tab back up the form left a page-type row and its Remove button wholly under the 64px sticky header (WCAG 2.4.11). | fixed in onboarding `3154f48`: controls get a scroll margin of the header height plus 1rem |
| F7 | Report a problem | 10 | axe `aria-allowed-attr` (critical): core puts `aria-required` on the reasons' fieldset. | fixed in `ae0876d`: the fieldset is `role="radiogroup"`, named by its legend and still required |
| F8 | Failure and retry; link landing (expired) | 5, 2 | The alert is added with role="alert" and also takes focus, so a real screen reader may read it twice. The proxy hears it once by focus, and logs the alert's insertion once. | fixed in 23-39: onboarding `1be2844` (expired link, failure) and `50e548b` (the unsubscribe refused and server-problem lines, orchestrator Q1 answer). The proxy now hears each once by focus, with no alert-shown entry. Earlier: answered (2026-11-08): the spec asks for both (row 2: "Focus lands on the alert (`role="alert"`, once)"; row 5: "Focus lands on the alert"). Whether a screen reader reads it twice can only be heard in the person's pass. Proposed for the orchestrator: keep the focus move and drop role="alert", as 22's error summaries do (see "Proposed edits") |
| F9 | Takedown confirmation | 11 | "Unpublish this page" came before "Keep page published" in the page and the Tab order. The spec says safe button first. | fixed in `2ce87c5` |
| F10 | Takedown confirmation | 11 | The spec describes a modal ("Tab stays inside the modal; Escape closes it and returns focus to the link that opened it"). It is a full page reached from the report mail, so there is no trigger on the page to return to. | answered (2026-11-08): as a page, no focus trap is needed. Focus starts on "Keep page published" and Escape goes back to the page, unchanged (tested). The row's wording is a proposed edit (see "Proposed edits") |
| F11 | Report a problem | 10 | After a failed submit, the email error and the reasons' error were not in their field's description; a screen reader on the field heard only "invalid". | fixed in `8918e84`: each message has an id and its field (for the reasons, the radiogroup) points at it, as 23-26 did for the consent box |
| F12 | Report a problem, register form | 9, 10 | Core's "Error message, N errors have been found" status message sits above the form's own "Fix these to continue" summary, so there are two summaries. | answered (2026-11-08): not a WCAG failure. Focus goes to one summary (the form's own on the report form; the core one on the register form, as 23-26 built). The same holds on Phase 22's importer forms (deferred-items.md). Left for the person's pass to judge the verbosity |
| F13 | Sign-up (/onboarding), AI choice | 3 | Reka's radio group puts an unnamed `radiogroup` around the named fieldset ("Which AI should your site use?"). | answered (2026-11-08): the radios sit in a group named by the legend, which the row asks for. Naming the outer radiogroup too would make a screen reader read the question twice |

Harness notes (not findings):
- **Arrow keys in Reka's radio group.** They check a radio only while the key is still down when
  focus lands. Playwright's instant press missed it, so the spec holds the key for 60 ms, as a
  person does. Space also checks.
- **Reka's radio-group root.** It has tabindex="0" and hands focus to the checked radio, so the
  walk maps the radio to its group.

## Second-model review (Codex)

Run 2026-11-08, `codex exec` (the local Codex CLI, read-only sandbox, ephemeral session).
- **What it got:** only the evidence:
  - the 22 tree snapshots, announcement logs and focus-order files;
  - 22 axe files, cut down to violations, passes and incomplete;
  - one screenshot per state (the last frame of each state's keyboard trace);
  - the 23-UI-SPEC accessibility checklist rows 1 to 12;
  - the brief "find anything a keyboard or screen-reader user would hit that these automated
    checks missed, against WCAG 2.2 AA".
- **Known items:** F4, F8, F12, F2b and F10 were named as already known.
- **Which run it saw:** the recorded run *before* the fixes for its own findings (C1, C3, C4).
  The tables in this file come from the final run, after those fixes.

### Verdict per state

| State | Codex verdict |
|-------|---------------|
| invite-empty | finding C1, C2 |
| invite-error | finding C1, C2 |
| invite-sent | finding C1, C2 |
| verify-ready | finding C1 |
| verify-expired | finding C1 |
| onboarding-full | finding C1 |
| signup-page-types | finding C1 |
| signup-key-checked | finding C1, C4 |
| signup-code-error | finding C1, C3, C4 |
| signup-error | finding C1 |
| success-progress | finding C1 |
| success-progress-steps | finding C1 |
| success-no-session | finding C1 |
| success-failed | finding C1 |
| success-stopped | finding C1 |
| success-welcome | finding C1 |
| unsubscribe-default | finding C1 |
| guide | agree |
| terms | agree |
| register-consent-error | agree |
| report-form | agree |
| report-error | agree |
| takedown | agree |

### Its findings, as it wrote them (shortened), and what was done

| # | Screen | 23-UI-SPEC row | Finding | Status |
|---|--------|----------------|---------|--------|
| C1 | Every sign-up site page (header) | 1 to 7, unsubscribe | The one visible logo takes focus twice through nested links. The first stop is named "Nuxt UI", which doesn't match what is shown (WCAG 2.4.3, 2.5.3). Evidence: `forward[0]` and `forward[1]` of every Nuxt focus file. UHeader wraps its title slot in its own link, named by its `title` prop (default "Nuxt UI"), and our NuxtLink sat inside it. | fixed in onboarding `1678ba1`: UHeader carries the name "LocalNodes home" and the address, and the slot holds only the logo. Test: one logo link, no link inside a link (`ab38fa8`, RED then GREEN) |
| C2 | Invite entry | 1 | Row 1's Tab path starts with a skip link; the sign-up site has none, so a keyboard user passes six header stops first. Codex: no WCAG 2.4.1 failure, because landmarks are present. | fixed in 23-39: onboarding `55bbcbc` ("Skip to main content", the first Tab stop on every sign-up page; Enter focuses main and leaves the address unchanged). Earlier: answered (2026-11-08): a skip link needs its words ("Skip to main content" or similar), and no 23-UI-SPEC or 22-UI-SPEC row has them. Under this plan's copy rule it is not built here. The question goes to the orchestrator (see "Proposed edits"). The main landmark is present, so 2.4.1 is met |
| C3 | Sign-up, code and AI key | 3 | Applying a refused code shows the message with no live announcement, alert or focus move (WCAG 4.1.3). The same held for a refused or empty AI key (found while fixing). | fixed in onboarding `9e49070`: a refusal moves focus to the field, whose description carries the message (tests in `ab38fa8`) |
| C4 | Sign-up, code and AI key | 3 | After "Apply code" and after "Check key", focus fell to the page (WCAG 2.4.3). The button is disabled while it works, and "Check key" is gone once the key is checked. | fixed in onboarding `9e49070`: a refusal goes to its field, an accepted code back to "Apply code", a checked key to "Replace key" |
| C5 | All | 1 to 12 | Limits of the evidence, as Codex listed them: no real screen-reader speech; no paste results; description associations not in the tree snapshots; transitions that weren't recorded; no mails; axe "incomplete" entries left for review. | answered (2026-11-08), point by point below |

C5, point by point:
- **Speech:** that is the deferred human pass.
- **Paste:** now checked, in "paste is never blocked" in `keyboard-phase23.spec.ts`. Email, the
  description, the AI key, the code, the report's Details and the report's Your email each take a
  paste, and the page doesn't cancel it.
- **Descriptions:** checked in `sr-proxy-phase23.spec.ts` with `toHaveAccessibleDescription` (see
  "Errors named by their field"). It wasn't in Codex's bundle.
- **Mails (row 12):** not in this plan's states; 22.1-07's Mailpit check covers the mail look.
- **axe "incomplete":**
  - The header-nav and alert-close contrast entries are text axe couldn't measure.
  - `aria-prohibited-attr` on the report form's error summary: Phase 22's
    `.localnodes-import-error-summary`, an `aria-labelledby` on a plain div. The summary takes
    focus and its whole text is read (focus entry in `a11y/sr-report-error-announcements.json`),
    so nothing is lost. Recorded in deferred-items.md with the other Phase 22 form items.

## Proposed edits for the orchestrator

These touch a 22-UI-SPEC or 23-UI-SPEC rule, so they are proposed, not made here.

1. **F8:** 23-UI-SPEC rows 2 and 5: drop `role="alert"` from the expired-link and failure alerts and
   keep the focus move, so the message is read once. This is the 22-UI-SPEC Part 3 error-summary
   rule (focus, not also a live region).
2. **F10:** 23-UI-SPEC row 11 and section 11: describe the takedown confirmation as a page, not a
   modal: "Focus starts on Keep page published. Escape goes back to the page." The "Tab stays inside
   the modal" and "returns focus to the trigger" clauses can't apply to a page opened from a mail.
3. **C2:** a skip link on the sign-up site. 23-UI-SPEC row 1 lists it first in the Tab path, but
   no row gives its words. It needs a copy row (for example the Drupal site's "Skip to main
   content") before it can be built.
4. **F2b:** a follow-up for the sign-up form: give its fields the id UFormField makes and read it
   from the input, as `14b24da` did for /invite. This changes 23-19's error-summary anchors and the
   unit tests that pin `id="ai-key"`, `id="promo-code"`, `id="signup-email"` and `id="page-type-new"`.

Edits 1, 3 and 4 were made in 23-39 (see the next section).

## 23-39 follow-up (skip link, F8, F2b)

Recorded 2026-11-08 on desktop-dev, after every 23-39 fix (onboarding `lane/phase-23` at `50e548b`).

- **Run:** `LN_RECORD=1 LN_BROWSER_CHANNEL=chromium npx --no-install playwright test -c tests/a11y/playwright.config.ts onboarding.spec.ts keyboard-phase23.spec.ts sr-proxy-phase23.spec.ts --project onboarding --output=/home/dev/executor-runs/23-39/onboarding`, on the built server (`NUXT_LAUNCH_OPEN=true` at build and run). **83 passed, 17 skipped, 0 failed** (4.1 min). The skipped tests are the Drupal states and the report-form paste check.
- **Traces and videos:** `/home/dev/executor-runs/23-39/onboarding/` on desktop-dev, outside the repo. An earlier recording was cut short by a desktop reboot at about 12:15. Nothing from it was kept: every file in `a11y/` comes from the complete run above.
- **Drupal projects** were not re-run. 23-39 changed no Drupal file, and every new or changed assertion sits behind the onboarding project guard.
- **Stop counts:** the per-state table above predates the skip link. The regenerated `a11y/focus-<state>.json` files are the current record. Every Nuxt state has one more stop, and its `forward[0]` is "Skip to main content", then "LocalNodes home".
- **Skip link:** `keyboard-phase23.spec.ts` "keyboard: the skip link (23-39)" checks 8 pages: /, /invite, /invite/verify with its token fragment, /onboarding (full), /success in progress, /success with no session, /unsubscribe and /cancel. On each:
  - the first Tab is the link, at least 8px, on screen and on top of the header;
  - Enter focuses `main#main-content`, and the address is unchanged;
  - the next Tab is past the header.

  The focused link was scanned on its own: `a11y/axe-skip-link-focused.json`, 0 violations.
- **/error** (orchestrator Q4 answer): no layout and no header, so no skip link. Its own "Go Home" link is the first Tab stop (keyboard spec "error page: …", and a source guard in onboarding `tests/unit/skip-link.test.ts`).
- **axe:** all 35 rescanned files have 0 serious or critical violations. They include verify-expired, every failed /success state, the two unsubscribe result states and the 7 hover states.

### F8: which alerts take focus (final)

| File:line (onboarding `50e548b`) | Takes focus? | Alert role |
|------------------------------|--------------|------------|
| app/pages/invite/verify.vue:73, the refusal box (expired, used, forged, no token) | yes | removed (F8) |
| app/components/ProvisioningFailed.vue:87, the failure box when not stopped (retry available, no retry on attempt 1 or 2, reason unknown) | yes | removed (F8) |
| app/components/UnsubscribePanel.vue:56, "This unsubscribe link doesn't work…" | yes | removed (F8, Q1) |
| app/components/UnsubscribePanel.vue:74, "Something went wrong on our side…" | yes | removed (F8, Q1) |
| app/components/ProvisioningFailed.vue:66, the stopped alert | no: focus goes to the stopped h1 | kept; the proxy logs it once |
| app/components/ProvisioningFailed.vue:111, the retry-request-failed alert | no: the button comes back | kept |
| app/pages/invite/verify.vue:92, the server-error alert | no | kept |
| app/pages/invite/index.vue:113, too many tries and server error | no | kept |
| app/components/OnboardingForm.vue:173, checkout could not start | no | kept |
| app/components/TopicTypesEditor.vue:151, the suggestion rate limit | no | kept |

`role="alert"` in the sign-up site's `app/`: 10 before, 6 after. The proxy now hears the expired-link and failure messages once each, by focus, with no alert-shown entry (`a11y/sr-verify-expired-announcements.json`, `a11y/sr-success-failed-announcements.json`).

### F2b: the no-scripts sign-up form test

`onboarding.spec.ts` "sign-up form: every field has its label" starts two things:
- a loopback Upstash REST stub that reports room;
- a second built sign-up server pointed at the stub.

Both live in `tests/a11y/helpers/onboarding-ssr.ts`. They use Node built-ins only, listen on 127.0.0.1, and the server gets an allowlisted environment with no keys.

With scripts off, /onboarding shows "Name Your Community", and:
- Community name, Email, "Describe your community (optional)" and New page type are each found by their label;
- every `label[for]` points at a field;
- no field has a fixed field id.

The stub recorded three commands (`a11y/ssr-upstash-stub-commands.json`): `get capacity:vps`, `zcount capacity:inflight <now> +inf` and `get capacity:apps`. None is a write.

## Human keyboard and screen-reader pass

human pass deferred: not done in Phase 23 and blocks nothing here; the orchestrator carries it to Phase 24's outside organizer (ROADMAP note needed, orchestrator-owned)

What only that pass can tell:
- how a real screen reader reads the alerts in F8 (once or twice);
- the two summaries in F12;
- verbosity and pronunciation;
- timing of the polite progress lines.

The automated runs above don't replace it.
