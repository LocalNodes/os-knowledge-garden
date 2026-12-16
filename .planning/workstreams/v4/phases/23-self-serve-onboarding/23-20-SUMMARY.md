---
phase: 23-self-serve-onboarding
plan: 20
subsystem: onboarding (Nuxt sign-up app, /success) and the fresh3 a11y harness
status: complete
tags: [nuxt, success-page, provisioning-status, retry, stop, welcome, reason-codes, axe, playwright, tdd]
requires:
  - 23-11 (shared/provisioning.ts, PROVISION_STATUSES, REASON_CODES)
  - 23-13 (checkA11y resultsDir, PHASE23_RESULTS_DIR)
  - 23-14 (POST /api/retry-provisioning, the status reply's six keys, stopped)
  - 23-18 (no AI key or key source on these pages)
  - 23-19 (SIGNUP_COPY, ln-invite-details, room and price read during server rendering)
  - 23-26 (Phase 23 a11y folder and project registration pattern)
provides:
  - app/utils/reason-copy.ts (REASON_SENTENCES for all 14 codes, reasonSentence, SUCCESS_COPY for 23-UI-SPEC sections 4 to 7, timeLine, pageTitle)
  - app/components/ProvisioningFailed.vue (failed, retrying, retry refused, failed with no retry, stopped)
  - useProvisioningStatus with reason, canRetry, stopped, readError, retrying, retryFailed, retried, retry(), activeStageLabel, minutesLine; no loginUrl
  - callbackToken now in server/utils/provision-handlers.ts (shared/provisioning.ts has no Node import)
  - fresh3 tests/a11y/onboarding.spec.ts and the "onboarding" Playwright project
  - 22 axe JSON files in .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/ (axe-invite-*, axe-verify-*, axe-onboarding-*, axe-success-*)
affects: [23-21, 23-22, 23-23, 23-29, 23-32]
tech-stack:
  added: []
  patterns:
    - "Poll until the server needs the person or the flow has ended: complete, stopped, or failed with a retry offered. A failure with no retry and not stopped keeps polling, because the server settles it on a status read (23-14)"
    - "A browser-loaded shared file imports no node:* module; server-only helpers live in server/utils"
    - "Playwright states on the Nuxt dev server wait for hydration (nuxtApp.isHydrating === false) before a click or a scan"
    - "Form states that the server renders from Redis are reached by a client-side router push after setting payload.state['$s<key>']"
key-files:
  created:
    - ../localnodes-onboarding/app/components/ProvisioningFailed.vue
    - ../localnodes-onboarding/app/utils/reason-copy.ts
    - tests/a11y/onboarding.spec.ts
  modified:
    - ../localnodes-onboarding/app/pages/success.vue
    - ../localnodes-onboarding/app/components/ProvisioningComplete.vue
    - ../localnodes-onboarding/app/components/GardenAnimation.vue
    - ../localnodes-onboarding/app/composables/useProvisioningStatus.ts
    - ../localnodes-onboarding/tests/unit/use-provisioning-status.test.ts
    - ../localnodes-onboarding/tests/fixtures/banned-claims.json
    - ../localnodes-onboarding/shared/provisioning.ts
    - ../localnodes-onboarding/server/utils/provision-handlers.ts
    - ../localnodes-onboarding/tests/unit/byo-key.test.ts
    - ../localnodes-onboarding/tests/unit/capacity.test.ts
    - ../localnodes-onboarding/tests/unit/community-seed.test.ts
    - ../localnodes-onboarding/tests/unit/provision-callback-auth.test.ts
    - ../localnodes-onboarding/tests/unit/provision-manifest.test.ts
    - ../localnodes-onboarding/tests/unit/retry-stop.test.ts
    - tests/a11y/playwright.config.ts
key-decisions:
  - "Polling keeps going on failed with no retry and not stopped (the plan said stop). 23-14 says that shape is a site failure inside its 10-minute window or a stop still running, and that the page drives both by polling"
  - "That in-between shape shows the failure alert only: no 'try once more' line and no button, since no retry is on offer. No new words"
  - "callbackToken moved from shared/provisioning.ts to server/utils/provision-handlers.ts: with the composable importing the shared lists, the dev server refused node:crypto in client code and every page 500'd"
  - "UI-SPEC wins over the plan on casing: the welcome h1 is 'Your Community's Site Is Ready' (section 7, Part 6 Title Case)"
  - "Browser titles keep the sign-up shape '‹Title› - LocalNodes' and follow the screen: progress and failure, stopped, welcome"
  - "'Open your site' and the guide link open in the same tab, each with the hidden words '(opens another site)'"
  - "The time line is 'About N minutes left.' from the countdown rounded up; 'About 1 minute left.' at one minute; hidden at zero"
  - "The onboarding Playwright project runs against the Nuxt dev server as the plan says; Nuxt DevTools' panel is excluded from the scan"
patterns-established:
  - "fresh3 tests/a11y onboarding project: a Playwright project with its own baseURL whose run skips the DDEV global setup"
requirements-completed: []
duration: about 25 min of commits (onboarding 09:08 to 09:15 local, fresh3 16:26 UTC), plus verification and axe runs
completed: 2026-11-08
actuals:
  tokens: 24900
  tasks: 2
  commits: 3
plan_head_before: "onboarding e8d01f1f7c415994745ec4e3e6994e067d1c51dc; fresh3 57e946d0c05efbeaec6080ecc1dd14353b29a983"
plan_head_after: "onboarding 40203166038b2f0dca5c62d55176f31cac84d2f6; fresh3 51bae1f (before this SUMMARY's commit)"
---

# Phase 23 Plan 20: Progress, Failure, Stopped and Welcome Screens Summary

**/success now shows the four steps from "Card saved" to "Your site is ready", the wait copy, and one polite live region that says only the step name. A failed build shows "Setting up your site didn't finish. You haven't been charged.", one plain sentence for the reason, the T-3 "try once more for free" line and a primary "Retry site setup" that calls /api/retry-provisioning. After the final stop it shows Board 6: "We Couldn't Set Up Your Site", the card-removed alert, "We've emailed you the details." and the home-page link, with no retry, read from the status reply's stopped key. A finished site gets "Your Community's Site Is Ready", "Open your site", "Check your email for your sign-in link.", three first steps and the guide link. There is no sign-in link or password button anywhere in app/. axe (WCAG 2.2 AA tags) finds zero violations of any impact in all 22 sign-up screen states, saved in the Phase 23 a11y folder.**

## What was built

**Task 1 (tracer): the /success page, test first.**
- `app/utils/reason-copy.ts`:
  - `REASON_SENTENCES`: one sentence per code, all 14 `REASON_CODES`, word for word from the 23-UI-SPEC "Reason codes" table. `reasonSentence()` gives the `unknown` sentence ("Something went wrong on our side.") for a missing or unrecognised code.
  - `SUCCESS_COPY`: every string of 23-UI-SPEC sections 4 to 7.
  - `timeLine(seconds)` and `pageTitle(title)`.
- `useProvisioningStatus`:
  - It imports `PROVISION_STATUSES` from `#shared/provisioning`. `RawStatus` is `ProvisionStatus | 'unknown'`, and a status not on the shared list reads as `unknown`. The hand-written status union is gone.
  - It exposes `reason`, `canRetry`, `stopped`, `readError`, `retrying`, `retryFailed`, `retried`, `retry()`, `activeStageLabel` and `minutesLine`. `loginUrl` and everything that read it are gone.
  - `shouldStopPolling(reply)` stops on complete, on stopped, and on failed with `canRetry`. Failed with no retry and not stopped keeps polling (Deviation 1).
  - `retry()` POSTs `{ session_id }` to `/api/retry-provisioning`. A press while one is in flight sends nothing. On 2xx it sets status `triggered`, clears the reason, restarts the countdown and resumes polling. On a refusal or an error it sets `retryFailed` and resumes polling, so a 409 for a stopped sign-up shows the stop on the next read.
  - A status read that fails sets `readError`, keeps the last good state and keeps polling. The next good read clears it.
  - `STAGES` are "Card saved", "Setting up your server", "Installing your site", "Your site is ready". A test checks they cover every shared status except `failed`, once each.
- `ProvisioningFailed.vue`:
  - **Failed:** h1 "Setting Up Your Site", then a danger alert inside a `role="alert"` box that takes focus when it appears. The alert holds the first line (600 weight) and the reason sentence. Under it go the retry line and one primary "Retry site setup" ("Retrying…" with a spinner, disabled only while its own request runs).
  - **Retry refused:** a second danger alert ("We couldn't start the retry. Try again in a moment.") sits above the button, and the button comes back.
  - **Failed with no retry and not stopped:** the alert only.
  - **Stopped:** h1 "We Couldn't Set Up Your Site" (takes focus), the danger alert, "We've emailed you the details." and "Back to the LocalNodes home page" (to `/`). No button.
- `ProvisioningComplete.vue`:
  - h1 "Your Community's Site Is Ready" (takes focus), "Your site: ‹host›", "Check your email for your sign-in link.", and a primary "Open your site" with the external icon and the hidden "(opens another site)".
  - h2 "Your first three steps", the three steps as an ordered list, and "Read the organizer guide" to `‹siteUrl›/guide`.
  - With no site address: no address line, no guide link, and "Back to the LocalNodes home page" in place of "Open your site".
  - The password button and the `loginUrl` prop are gone.
- `success.vue`:
  - forced light, `UContainer max-w-2xl py-16`, and one `aria-live="polite"` region. It says the step name on a change ("Setting up your server.") and "Retrying site setup." on a retry, nothing else;
  - the browser title follows the screen;
  - the progress screen keeps the decorative animation (now `aria-hidden="true"`; `main.css` already flattens it under reduced motion), the h1, the intro (or "Trying again. This usually takes about 4 minutes." after a retry), the time line (not announced), the neutral "Couldn't check your site's progress right now…" alert when a read fails, the step list and the under-steps line;
  - the empty state keeps its h1 and existing body, and its link reads "Back to the home page".
- `ProvisioningProgress.vue` needed no change. It has no white text and no strikethrough after 22.1, and its labels come from `STAGES`.
- `banned-claims.json`: `ProvisioningFailed.vue` and `reason-copy.ts` added to `signupSources`. `mailSources` is unchanged.

**Task 2: axe over every sign-up screen state (fresh3).**
- `tests/a11y/playwright.config.ts`:
  - new project `onboarding`, with `baseURL` from `LN_ONBOARDING_URL` (default `http://localhost:3000`) and an empty storage state. It runs only `onboarding.spec.ts`.
  - When every `--project` on the command line is `onboarding` (either `--project onboarding` or `--project=onboarding`), `globalSetup` and `globalTeardown` are skipped, because they shell out to `ddev drush`. Playwright runs them for the whole config whichever projects are picked.
  - When the onboarding project is picked, the config sets `LN_ONBOARDING_PICKED=1`. The spec's `beforeAll` then fails if the Nuxt site isn't answering, and in a run of every project it skips instead. So the Drupal suite doesn't need the Nuxt server.
- `tests/a11y/onboarding.spec.ts`: 22 tests, each a state, each asserting the state's words before `checkA11y(page, screen, state, { resultsDir: PHASE23_RESULTS_DIR })`.
  - Every page waits for Nuxt to hydrate (`$nuxt.isHydrating === false`) before a click or a scan.
  - The mouse is moved off any clicked button before the scan (23-19's hover finding).
  - Nuxt DevTools' panel (`#nuxt-devtools-container`, `nuxt-devtools-frame`) is excluded: the dev server adds it and it never ships. Its own label failed `color-contrast` on the first run.
  - The form states load `/invite` first. The test answers `/api/capacity`, `/api/price` and `/api/check-subdomain` in the browser, sets `payload.state['$sln-invite-details']` to an invited address and pilot code, then router-pushes to `/onboarding`.

## axe results (axe-core 4.13, wcag2a/aa, wcag21a/aa, wcag22aa; Chrome, Nuxt dev server, launch open)

Every file: **0 violations of any impact.** Files are `.planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-<screen>-<state>.json`.

| Screen | State (file suffix) | Passes | Serious or critical | Other |
|---|---|---|---|---|
| Invite entry | empty | 27 | 0 | 0 |
| Invite entry | error-address | 27 | 0 | 0 |
| Invite entry | too-many | 27 | 0 | 0 |
| Invite entry | sent | 25 | 0 | 0 |
| Link landing | ready | 23 | 0 | 0 |
| Link landing | expired | 21 | 0 | 0 |
| Sign-up | full | 21 | 0 | 0 |
| Sign-up | filled | 27 | 0 | 0 |
| Sign-up | error-summary | 27 | 0 | 0 |
| Sign-up | code-error | 27 | 0 | 0 (1 incomplete, below) |
| Sign-up | key-checked | 27 | 0 | 0 |
| Progress | progress | 21 | 0 | 0 |
| Progress | no-session | 21 | 0 | 0 |
| Progress | status-unreadable | 21 | 0 | 0 |
| Failure | failed | 23 | 0 | 0 |
| Failure | reason-unknown | 23 | 0 | 0 |
| Failure | retrying | 23 | 0 | 0 |
| Failure | retry-failed | 23 | 0 | 0 |
| Failure | failed-no-retry | 21 | 0 | 0 |
| Stopped | stopped | 21 | 0 | 0 |
| Welcome | welcome | 21 | 0 | 0 |
| Welcome | welcome-no-address | 21 | 0 | 0 |

The plan's 13 truth states map to: invite (`invite-empty`), sent (`invite-sent`), verify (`verify-ready`), expired (`verify-expired`), onboarding filled, error (`onboarding-error-summary`, also `invite-error-address`), full, code error, AI key checked, success progress, failed, stopped and welcome. The other nine are the remaining 23-UI-SPEC checklist states for rows 1, 4, 5 and 7.

`code-error` has one "incomplete" (needs review): `color-contrast` on three header nav links, whose background axe could not work out because the sticky header overlaps them after the scroll. It is not a violation.

## Verification

| Check | Result |
|---|---|
| Task 1 verify: `npx vitest run tests/unit/use-provisioning-status.test.ts tests/unit/use-provisioning-countdown.test.ts tests/unit/landing-claims.test.ts` | 3 files, 244 passed |
| Full vitest (onboarding) | **36 files, 1299 passed** (baseline 1273 in 36) |
| `npm run build` | complete; postbuild `RESULT: PASS`; no "externalized for browser compatibility" warning (there was one before the callbackToken move) |
| `npm run check:claims` | `RESULT: PASS` |
| `npm run typecheck`, `error TS` lines | **35** (baseline 38). The three `shared/provisioning.ts … Cannot find module 'node:crypto'` lines are gone. `provision-handlers.ts` already imported `node:crypto`, so moving the function there added no line |
| `grep -rn 'loginUrl' app` (onboarding) | nothing (baseline: the composable, success.vue and ProvisioningComplete.vue) |
| Task 2 verify: `npx --no-install playwright test -c tests/a11y/playwright.config.ts --project onboarding` | **22 passed** (59.8 s), no DDEV |
| `--project=onboarding -g 'no session'` | 1 passed; the equals form also skips the DDEV setup |
| `--list` with no project | 410 tests in 20 files; the config loads with all four projects |
| Package files | no change to `package.json` or `package-lock.json` in either repo |

**Mutation checks** (restored afterwards):
- Making `shouldStopPolling` stop on every failure fails 2 tests.
- Removing the in-flight guard from `retry()` fails 1 test.

**Red evidence:** the RED file failed to load (`Cannot find module '~/utils/reason-copy'`), and it also asserts the new labels, keys and polling rules that the old composable did not have.

**Tracer gate:** Task 1 has no `gate` attribute and its `<verify>` is automated only, so under `end-of-phase` the gate is a re-run: 3 files, 244 passed after the GREEN commit. I then went on to Task 2.

**Served checks:** in Chrome against the dev server, the failed, welcome, progress and stopped screens render as specified (screenshots in the run's scratch folder, not committed). Before the callbackToken move, the same probe showed `/success` as a 500 page.

## Commits (not pushed)

Onboarding repo, branch `lane/phase-23`:
1. `06acf41` test(23-20): RED.
2. `4020316` feat(23-20): GREEN (tracer), with the callbackToken move.

`git rev-list --count e8d01f1..HEAD` = 2.

fresh3, `main`:
1. `51bae1f` test(23-20): the onboarding project, the spec and 22 axe JSON files.
2. The SUMMARY commit that follows this file.

Measured with `git log --grep='(23-20)' 57e946d..HEAD`. The orchestrator also commits on `main`.

## Deviations from Plan

**1. [Rule 1, plan bullet vs 23-14] Polling continues on failed with no retry and not stopped.**
- The plan's behaviour bullet says polling stops "on failed with canRetry false".
- 23-14 (server truth): a site's own failure inside its 10-minute window reads `failed, canRetry false, stopped false` and can still turn `complete`. A stop that is running or was cut short reads the same. "The success page drives the 10-minute settle by polling", and `stopped` "turns true on a later poll".
- Stopping there would leave the person on a dead failure screen until a reload.
- So the poll stops on complete, on stopped, and on failed with `canRetry` true. Named tests cover each case.

**2. [Rule 3, outside the file list] `callbackToken` moved out of `shared/provisioning.ts`.**
- The plan's key link has the browser composable import `PROVISION_STATUSES` from `#shared/provisioning`. That file imported `createHmac` from `node:crypto`.
- In the dev server every page then failed with `Module "node:crypto" has been externalized for browser compatibility. Cannot access "node:crypto.createHmac" in client code`, so `/success` was a 500. The production build only warned, because tree-shaking dropped the import.
- `callbackToken` now lives in `server/utils/provision-handlers.ts` (the one server importer, which already imported `node:crypto`). Six test files now import it from there: byo-key, capacity, community-seed, provision-callback-auth, provision-manifest and retry-stop. The shared file's header says no Node built-in may be imported there.
- The lists stay in `shared/provisioning.ts`, so there is still one copy.

**3. [Test fix in GREEN] One RED assertion was too broad.** `not.toMatch(/Set Your Password|login/i)` also matched the welcome step "Set your password." from the UI-SPEC. It now checks for the old button text case-sensitively, and checks the HTML for a `login` or `user/reset` link.

**4. [UI-SPEC wins] Casing and words.**
- The plan's truth says "Your community's site is ready". 23-UI-SPEC section 7 applies Part 6 Title Case, so the h1 is "Your Community's Site Is Ready".
- The sign-in line is "Check your email for your sign-in link." (with the full stop).
- The empty state's link is "Back to the home page" (section 4). The stopped and no-address links are "Back to the LocalNodes home page" (sections 6 and 7).

**5. [Gaps in the UI-SPEC, filled without new copy; the orchestrator to confirm]**
- **Time line at one minute and at zero.** The UI-SPEC gives "About 3 minutes left.". At one minute the page shows "About 1 minute left." (the singular of the same row), and at zero it hides the line. No "almost done" wording was invented.
- **Failed with no retry and not stopped** has no UI-SPEC row. It shows the section 5 alert (first line and reason sentence) and nothing else.
- **Guide link.** It reuses "(opens another site)" as hidden text, the same as "Open your site". The icon alone is hidden from assistive technology.
- **Empty-state body.** The UI-SPEC says "Existing page", so the body "No active session -- looks like you reached this page without completing checkout." is unchanged. It uses "session" and "checkout", which may count as system words under the plan's prohibition. It needs a UI-SPEC row (h1 casing too: "Nothing to show here" is kept as quoted, not Title Case).

**6. [Rule 3, harness] The DDEV global setup is skipped for an onboarding-only run.**
- The plan says the onboarding project needs no Drupal and no DDEV. The config-wide global setup and teardown call `ddev drush`, so the config now skips them when only `onboarding` is picked.
- No other spec's behaviour changes. A run of every project still runs them, and the onboarding spec skips there if the Nuxt site is down.

**7. [Harness] Scans wait for hydration.** A scan of `/invite` before hydration found `label` (critical): the server-rendered `<label for="v-0-1">` doesn't match the input's `id="invite-email"`. Vue fixes it on hydration. All states now wait for hydration. The server HTML gap is a hand-off for 23-29, not a 23-20 file.

**8. Not built, on purpose (D-15, B-1 not acknowledged):** no declined-card, 3DS or paused states, and no billing wording.

## Authentication Gates

None. The dev server ran with only `NUXT_LAUNCH_OPEN=true`: no Stripe, Resend, Upstash, Gemini, OpenRouter, Coolify or GitHub keys. Every sign-up API the browser called was answered by `page.route`. The dev server was stopped after the run (ports 3000 and 3100 free).

## Known Stubs

None in the files this plan created or changed. The unsubscribe page is still waiting on copy (window 41, 23-19), untouched here.

## Threat Flags

None. No new endpoint, auth path or schema. The retry button only calls the existing gated route (T-23-63), and the page shows no reason code, key or sign-in link (T-23-62, T-23-01).

## Known open items (recorded, not fixed)

- Primary-button hover contrast is 3.49:1, from Nuxt UI's theme (23-19 finding, owned by 23-29). The scans move the mouse off first.
- The socialblue `listitem` issue is on the Drupal side (23-13, 23-26).
- The unsubscribe page waits on copy (WINDOWS #41).

## Hand-offs

**23-21 (runbook):**
- To rerun the screen scans: `NUXT_LAUNCH_OPEN=true npm --prefix ../localnodes-onboarding run dev`, then `npx --no-install playwright test -c tests/a11y/playwright.config.ts --project onboarding` (set `LN_ONBOARDING_URL` for another port). The dev server needs no secrets.
- `callbackToken` is now imported from `server/utils/provision-handlers.ts`. Any runbook or script note that names `shared/provisioning.ts` for it is out of date. The workflow's openssl computation is unchanged.

**23-22 (dry run):**
- On a real failure, check that the reason sentence matches the code the workflow sent, and that the page never shows the code.
- Press "Retry site setup" once: the page should return to the steps with "Trying again. This usually takes about 4 minutes." and a fresh countdown.
- Fail a second time: the page should move to Board 6 by itself (no reload) once the stop finishes, and a reload should show the same.
- On success: focus lands on the h1, "Open your site" goes to the site in the same tab, the guide link goes to `/guide`, and the sign-in link arrives only by email.

**23-23:** nothing new from this plan. The OpenRouter recall line is a 23-19 item.

**23-29 (a11y):**
- The 22 axe files are a clean baseline. They were scanned on the dev server with the DevTools panel excluded. A pass on the built server (`node .output/server/index.mjs`) would confirm it without DevTools.
- **New finding:** `/invite`'s server-rendered label has `for="v-0-1"` while the input's id is `invite-email`, so until hydration (or with scripts off) the Email field has no label. The cause is the explicit `id` on the UInput inside UFormField in `app/pages/invite/index.vue` (23-28's file). Likely fix: drop the explicit id and use the field's own, or give UFormField the same id. The same pattern may exist elsewhere.
- Not done here: keyboard-only and screen-reader passes for rows 4 to 7. Focus moves are built: the alert on failure, the h1 on stopped, the h1 on welcome.
- One polite region on /success; the failure alerts are `role="alert"`.

**23-32 and the B-1 plans:**
- The declined-card, 3DS and paused states need their own copy and screens. `ProvisioningFailed.vue` holds build failures only (D-15).
- The status reply has no billing field today. When B-1 adds one, extend `shouldStopPolling` and add the new screen as its own branch in `success.vue`, before the build-failure branch. Don't overload `stopped`, which means "build failed twice, card removed".
- B-1's "the welcome mail waits for payment" fits the welcome screen as built: it promises the sign-in link by email and links nothing itself. If a site can sit built but unpaid (3DS hold), the status should not be `complete` until it is paid, or the welcome will show too early.

**Orchestrator (copy, optional):** confirm or supply rows for the time line at one minute and zero, the failed-with-no-retry shape, and the empty-state body (Deviation 5).

**Not done here, by rule:** STATE.md, ROADMAP.md and REQUIREMENTS.md are untouched, and no `state.*` or `requirements mark-complete` verb was run. ONB-01, ONB-02 and PLACE-01 are for the orchestrator. Nothing was pushed in either repo.

## Self-Check: PASSED

- The created files exist: `ProvisioningFailed.vue` and `reason-copy.ts` in the onboarding repo, and `tests/a11y/onboarding.spec.ts` in fresh3. All 22 `axe-{invite,verify,onboarding,success}-*.json` files are on disk.
- `06acf41` and `4020316` are ancestors of `lane/phase-23` HEAD, and the onboarding tree is clean. `51bae1f` is an ancestor of fresh3 `main` HEAD.
- Nothing was pushed, and no remote was touched.


## Follow-up (2026-11-08): an unknown session id shows the empty state; the /cancel copy is not changed yet

### The unknown-session bug (orchestrator hand-off from 22.1-12)

**The bug.** `/success?session_id=<anything>` showed the build steps, as if a build were running. The status read answered `{status: 'unknown'}` whenever `provision:{id}` was missing, and the page treated "unknown" as step 0, "Card saved". But "unknown" meant two things. It covered a real sign-up whose `checkout.session.completed` webhook had not written its state yet: Stripe sends the organizer to /success straight away, so this is every real sign-up for a few seconds. It also covered an id that is not ours (a typo, an old link, an expired sign-up). If the page had treated unknown as empty, every real sign-up would have seen "Nothing to Show Here" before its steps appeared.

**The fix tells the two apart on the server.**
- New `server/utils/checkout-marker.ts`. After Stripe returns a session with a URL, `create-checkout` writes `checkout:{sessionId}`, which holds only the time it was written, for 86400 seconds. That is no longer than the state it stands in for: `PROVISION_TTL` is also a day, and it is refreshed on every write after the marker. So an expired sign-up reads as not found. A marker that can't be written is logged as "create-checkout: session not marked" and never blocks a checkout that already exists.
- `checkout.session.expired` deletes the marker through the new webhook dep `releaseCheckoutMarker`, wired to `forgetCheckout`.
- `handleProvisionStatus`: with no state and a marker, the reply is `{status: 'unknown'}`, still waiting, as before. With no state and no marker, it is `{status: 'unknown', notFound: true}`. A body flag was used rather than a 404, because the launch gate already answers 404 on this route and the client reads any error as "can't read the status right now".
- `useProvisioningStatus` has a `notFound` ref, and `shouldStopPolling` stops on `notFound`. `success.vue` shows the empty state for `!sessionId || notFound`: "Nothing to Show Here", its body and "Back to the home page". It shows no build steps.
- The browser title for the empty state is now "Nothing to Show Here - LocalNodes", with or without a session id. Before, it fell through to "Setting Up Your Site - LocalNodes". This reuses the approved h1 as the title, the way every other state does. No words are new.

**Tests, test first.**
- RED `c615ae7` added tests for:
  - the status read: unknown with no marker, waiting with a marker, the marker's day, and the expired hook deleting it;
  - checkout: it writes the marker, writes none on a Stripe error or a missing URL, and goes ahead when the marker write fails;
  - the expired webhook deleting the marker, open and closed, and the route wiring;
  - the composable and `shouldStopPolling`;
  - the mounted `/success` page with an unknown id, with no id, and with a marked session that is still waiting.
- GREEN `01e71b5`: 1966 of 1966 in 45 files. The source-order test now looks for `v-if="!sessionId || notFound"`. The condition is written out in the template, so the branches below still see `sessionId` as a string; an `empty` computed broke that and added a typecheck error, which this fixed.
- fresh3 `246b6ce3` adds the a11y state "progress, unknown session" next to "progress, no session". It mocks `{status: 'unknown', notFound: true}`, then checks the h1, the title, the body, the link and that no "Card saved" appears. axe on `axe-success-unknown-session.json`: **0 violations**, 21 passes.

**Known limits, recorded, not fixed.**
- The server render and the first client moment still show the progress markup for an unknown id, until the first status read returns. That read runs as soon as the page starts in the browser, so the delay is one round trip. Removing it needs a status read during server rendering, which would bypass the a11y harness's `page.route` mocks. That is outside a small follow-up.
- The marker is written only on the invited checkout path, where Redis is wired. The public path (launch open, no invite) runs with `redis: undefined` by design, so it writes no marker. Its sessions would read as not found until their webhook writes state. That path is unreachable while the launch is closed. It needs the marker before the launch opens.
- A session that was marked but whose webhook never writes state (for example, the invited re-check refused it) still shows the waiting steps until the marker's day ends. That is how it behaved before this fix.

**a11y run.** Built server: `NUXT_LAUNCH_OPEN=true npm run build`, then `node .output/server/index.mjs` on 127.0.0.1:3000 with `NUXT_LAUNCH_OPEN=true`. From fresh3: `npx --no-install playwright test -c tests/a11y/playwright.config.ts --project onboarding`.
- Result: 96 passed, 17 skipped and 1 failed. The failure was sr-proxy `signup-key-checked`, which expected 3 AI radios; that is the 23-18 flag working as intended.
- After the spec changed to 2 (`a88325fc`), `sr-proxy-phase23` was rerun alone: 22 passed, 6 skipped.
- The 40 other rescanned axe files have the same violations and passes as the committed ones. They were restored rather than committed, since only timestamps had changed. The server was stopped by its PID afterwards, and port 3000 is free.

### The /cancel copy

**Skipped.** When this item was reached, the inbox held no orchestrator answer approving the proposed /cancel words ("cancel copy OK" or the orchestrator's own words). The UI-SPEC row and the `app/pages/cancel.vue` change were not made. The proposal stands in the inbox entry "orchestrator hand-off from 22.1-12".

**Commits.** Onboarding: `c615ae7` (test) and `01e71b5` (fix). fresh3: `246b6ce3` (a11y state and axe record).
