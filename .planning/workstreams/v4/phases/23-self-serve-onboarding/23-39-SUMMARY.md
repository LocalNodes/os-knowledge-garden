---
phase: 23-self-serve-onboarding
plan: 39
subsystem: sign-up site accessibility (skip link, F8 single-read alerts, F2b labels before hydration)
tags: [a11y, wcag, nuxt, nuxt-ui, playwright, axe, vitest, skip-link, ssr]
status: complete
requires:
  - 23-19 (the sign-up form and its error summary; UnsubscribePanel)
  - 23-20 (/invite/verify, /success failure screen)
  - 23-29 (the keyboard and screen-reader proxy specs, the built-server method, findings F8, F2b, C2)
  - 23-38 (ProvisioningFailed as it left it: attempt key, next-step line)
provides:
  - "Skip to main content" as the first Tab stop on every sign-up page (default layout), main#main-content tabindex -1
  - No alert role on the four alerts that take focus (expired link, failure, unsubscribe refused, unsubscribe server problem)
  - The sign-up form's 8 labelled inputs keep UFormField's ids; the error summary is keyed by field name
  - tests/a11y/helpers/onboarding-ssr.ts (startUpstashStub, startSignupServer)
affects: [23-21, 23-22, 24]
tech-stack:
  added: []
  patterns:
    - "A skip link whose click handler focuses main through a ref and prevents the fragment jump, so a token in the address fragment survives"
    - "A focused alert carries no alert role: the focus move reads it once"
    - "Fields are found by their UFormField name inside their own form or section, never by a fixed document id"
    - "A test-started loopback REST stub (Node built-ins) stands in for Upstash so a server-side read succeeds in a no-scripts test"
key-files:
  created:
    - ../localnodes-onboarding/tests/unit/skip-link.test.ts
    - tests/a11y/helpers/onboarding-ssr.ts
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/axe-skip-link-focused.json
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/ssr-upstash-stub-commands.json
  modified:
    - ../localnodes-onboarding/app/layouts/default.vue
    - ../localnodes-onboarding/app/pages/invite/verify.vue
    - ../localnodes-onboarding/app/components/ProvisioningFailed.vue
    - ../localnodes-onboarding/app/components/UnsubscribePanel.vue
    - ../localnodes-onboarding/app/components/OnboardingForm.vue
    - ../localnodes-onboarding/app/components/TopicTypesEditor.vue
    - ../localnodes-onboarding/app/components/AiChoiceField.vue
    - ../localnodes-onboarding/app/components/PromoCodeField.vue
    - ../localnodes-onboarding/tests/unit/invite-pages.test.ts
    - ../localnodes-onboarding/tests/unit/use-provisioning-status.test.ts
    - ../localnodes-onboarding/tests/unit/onboarding-form.test.ts
    - ../localnodes-onboarding/tests/unit/unsubscribe-page.test.ts
    - tests/a11y/keyboard-phase23.spec.ts
    - tests/a11y/onboarding.spec.ts
    - tests/a11y/sr-proxy-phase23.spec.ts
    - tests/a11y/helpers/phase23-states.ts
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/23-A11Y-EVIDENCE.md
    - .planning/workstreams/v4/phases/23-self-serve-onboarding/a11y/ (86 records from one complete run)
decisions:
  - "The skip link sits at z-[100]: the header and banner are z-50; the only other z-[100] is Nuxt UI's toaster, which sits in another corner"
  - "The skip link's text is text-highlighted on bg-default, not primary (primary on white is 3.49:1, F1)"
  - "F8 extended to UnsubscribePanel's two result lines (orchestrator Q1 answer, 2026-11-08)"
  - "/error keeps no skip link: no layout, no header, and its own Go Home link is the first Tab stop (orchestrator Q4 answer); guarded by a unit source check and a keyboard test"
  - "Tab walks to a sign-up field match the live id read from its label, not focused().name, which is empty for inputs"
metrics:
  started: 2026-11-08T18:40:00Z
  completed: 2026-11-08T20:20:00Z
  duration: "about 100 minutes, including a desktop reboot at about 12:15 local"
  tasks: 3
  files: 19
estimate:
  tokens: 110000
actuals:
  tokens: 13714
  tasks: 3
  commits: 10
plan_head_before: afa14936fb6f9629efc38ba7a7eafeb6d8315ce7
plan_head_after: 87fb44a3d60781598017f0773a77c6d589b578ed
---

# Phase 23 Plan 39: Skip link, single-read alerts (F8) and form labels before hydration (F2b) Summary

**Every sign-up page now opens with "Skip to main content". It is the first Tab stop, is hidden until it has focus, and on Enter it focuses `main#main-content` without changing the address, so the /invite/verify token fragment survives. The four alerts that take focus (expired link, setup failed, and the two unsubscribe result lines) have lost the alert role, so the focus move reads each one once. The proxy logs no alert-shown entry for them. The sign-up form's 8 labelled inputs keep the ids UFormField gives them, so their labels match in the server HTML. A no-scripts test proves this on a second built server backed by a loopback Upstash stub. The error summary links by field name. axe finds zero serious or critical issues on all 35 rescanned states.**

`actuals.tokens` is chars/4 over the added lines of the code, test and evidence diff, without the regenerated a11y JSON. `actuals.commits` (10) is `git rev-list --count afa1493..HEAD` in fresh3. Three of those commits are the coordinator's (`48d3a16`, `2c05e8d`, `1d92b97`), so 23-39 made 7 fresh3 commits. It also made 10 onboarding commits, which this count leaves out. This SUMMARY's own docs commit comes after `plan_head_after`.

## What was built

**Task 1 (tracer): the skip link (C2).**
- `app/layouts/default.vue`:
  - `<a href="#main-content">Skip to main content</a>` comes first, before `<AppHeader />`;
  - its classes: `sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100]`, padding, `rounded-md`, `bg-default text-highlighted underline` and the outline-primary focus ring;
  - `main` carries `id="main-content" tabindex="-1"` and `focus:outline-none`;
  - the click handler calls `preventDefault()` and focuses main through a template ref.
- z-index: the header (`.nuxt/ui/header.ts`) and the banner are z-50. Only Nuxt UI's toaster is at z-[100], in another corner.
- Forward walk, invite-empty: `forward[0]` A "Skip to main content" (section document, visible, indicator true), `forward[1]` A "LocalNodes home" (header). Every Nuxt state's focus file now has the skip link first and one more stop than in 23-29.
- `helpers/phase23-states.ts`: the signup-error summary locator is tag-scoped to `div[tabindex="-1"]`. A grep of `tests/a11y` found no other untagged tabindex -1 locator; the only other hits are comments and the walker's selector in `helpers/keyboard.ts`.
- Tracer gate: the task has no `gate` attribute and its verify is automated, so under end-of-phase the gate is a re-run. The re-run passed: skip-link 6, full vitest 1480 in 39 files, keyboard spec 28 passed and 11 skipped.

**Task 2: F8.**
- verify.vue: the refusal box loses the alert role. ProvisioningFailed.vue: the failure box, when not stopped, loses it. Their focus moves are unchanged.
- **Q1, added mid-run:** UnsubscribePanel.vue's refused and server-problem lines lose the role too, with their own RED (`3888aae`, `7460e9f`), GREEN (`50e548b`) and rescans.
- No alert that takes no focus was touched. 23-38 added no new focused alert.

**Task 3: F2b.**
- The fixed field ids are gone from OnboardingForm.vue (3), TopicTypesEditor.vue (description, rows, new type), AiChoiceField.vue (1) and PromoCodeField.vue (1). `ai-billing`, `ai-replace-key`, `promo-code-apply`, `promo-code-panel`, `ai-choice-legend` and `page-types-heading` stay.
- The error summary's entries are `{ name, message, href }`. `href` is `'#' + fieldNamed(name).id`, read when the errors are collected. Each link focuses its field by name inside the form ref.
- TopicTypesEditor finds `topicTypes.N` and `newType` by name inside its section. AiChoiceField and PromoCodeField focus through the input's `inputRef`, as 14b24da did.
- `tests/a11y/helpers/onboarding-ssr.ts`:
  - `startUpstashStub()` binds 127.0.0.1 on port 0 and refuses any token but its own. It handles `/` and `/pipeline` (and `/multi-exec`) and base64 response encoding. It answers GET capacity:vps (a fresh report), GET capacity:apps ("0") and ZCOUNT capacity:inflight (0), gives null to anything else, and records every command.
  - `startSignupServer()` spawns the build with an allowlisted environment: PATH, HOME, NODE_ENV, HOST, PORT, NUXT_LAUNCH_OPEN, the stub URL and token, and NUXT_CAPACITY_MAX_SITES 5. It polls /invite and stops with SIGTERM.
- **Stub's recorded commands** (closing run): `["get","capacity:vps"]`, `["zcount","capacity:inflight","<now>","+inf"]`, `["get","capacity:apps"]`. No write.

**Q4 (orchestrator answer):** /error needs no skip link. Two guards record that it already holds:
- unit `skip-link.test.ts` "the error page has no layout and no header…". Mutation proof: adding `<AppHeader />` to error.vue makes it fail; the file was restored.
- keyboard "error page: no layout and no skip link; its own content is the first Tab stop": a 404, no skip link, no header, and the first Tab is "Go Home".

## F8 inventory (final, onboarding `50e548b`)

| File:line | Takes focus? | Alert role |
|-----------|--------------|------------|
| app/pages/invite/verify.vue:73, the refusal box | yes | **removed** |
| app/components/ProvisioningFailed.vue:87, the failure box when not stopped | yes | **removed** |
| app/components/UnsubscribePanel.vue:56, the refused line | yes | **removed** (Q1) |
| app/components/UnsubscribePanel.vue:74, the server-problem line | yes | **removed** (Q1) |
| app/components/ProvisioningFailed.vue:66, the stopped alert | no (h1 takes focus) | kept |
| app/components/ProvisioningFailed.vue:111, the retry-request-failed alert | no | kept |
| app/pages/invite/verify.vue:92, the server-error alert | no | kept |
| app/pages/invite/index.vue:113, too many tries and server error | no | kept |
| app/components/OnboardingForm.vue:173, checkout could not start | no | kept |
| app/components/TopicTypesEditor.vue:151, the suggestion rate limit | no | kept |

`grep -rho 'role="alert"' app | wc -l` gives **6**. It was 10; the plan's target of 8 was cut by 2 more by the Q1 answer. Per file: verify.vue 1, ProvisioningFailed.vue 2, UnsubscribePanel.vue 0 (the plan's acceptance said 2, superseded by Q1), and invite/index.vue, OnboardingForm.vue and TopicTypesEditor.vue 1 each.

Remaining `getByRole('alert')` uses in tests/a11y/onboarding.spec.ts (phase23-states.ts has none):
- Line 136: expired link, count 0 (absence check).
- Line 235: failed with retry available, count 0 (absence check).
- Line 273: retry request failed. Kept row.
- Line 317: stopped. Kept row.
- Lines 400 and 415: unsubscribe refused and server problem, count 0 (absence checks, Q1).

## Verification

| Check | Result |
|---|---|
| Full vitest (onboarding) | **1539 passed in 39 files**, up from 1474 in 38 after 23-38. By task: 1480 after Task 1, 1533 after Task 2, 1537 after Task 3, 1539 after Q1 and Q4 |
| `NUXT_LAUNCH_OPEN=true npm run build` | exit 0; postbuild `RESULT: PASS` |
| `npm run check:claims` | `RESULT: PASS` |
| `npm run typecheck`, `error TS` lines | **16**, the same as the baseline of 16 saved after 23-38. All 16 are in server files 23-39 never touched (check-code, early-access, invite request and verify, stripe-webhook, redis.ts). The saved line set was lost when the reboot cleared /tmp, so the subset check rests on the count and the file list |
| Closing recorded run (`LN_RECORD=1`, `--project onboarding`, three specs) | **83 passed, 17 skipped, 0 failed** (4.1 min). Trace and video: `/home/dev/executor-runs/23-39/onboarding/` |
| Task verifies | Task 1: 28 passed, 11 skipped. Task 2: 81 passed, 17 skipped. Task 3: 82 passed, 17 skipped |
| axe | All 35 rescanned axe files have 0 serious or critical issues, including `axe-skip-link-focused.json` (0 violations, 27 passes), verify-expired, every failed /success state, both unsubscribe result states and 7 hover states |
| Announcements | `sr-verify-expired` and `sr-success-failed`: one focus entry with the message, no alert-shown, no live entry. `sr-success-stopped`: alert-shown once, then focus to the h1 (unchanged) |
| Acceptance greps | `Skip to main content` and `id="main-content"` in default.vue: 1 each, and the skip link line comes before `<AppHeader`. Fixed field ids in the four components: 0 each. `page-type-` in TopicTypesEditor: 0. Kept ids: 4. Old locator grep in the four a11y files: 0 each. Package imports in onboarding-ssr.ts: 0 |
| Onboarding push URL | `no_push`; nothing pushed in either repo |
| Servers | :3000 and the second server stopped; port 3000 free |

**RED evidence.**
- Task 1: skip-link.test.ts failed 5 of 6. The keyboard spec failed 26: 16 states on the first stop, the header test, 8 pages and the axe scan.
- Task 2: the unit tests failed 52, and the a11y specs failed 9 on F8.
- Task 3: onboarding-form failed 4. On the pre-F2b build, only the no-scripts form test failed, at "Community name is found by its label" (count 0).
- Q1: the unit tests failed 3, and onboarding.spec failed 2.

The Drupal projects were not re-run: no Drupal file changed, and every new or changed assertion sits behind the onboarding project guard.

## Commits

Onboarding, `lane/phase-23` (push URL `no_push`, not pushed), 10 commits:
- `3729c19` test: skip link (RED)
- `55bbcbc` feat: skip link (C2)
- `ec641f5` test: F8 unit (RED)
- `9e2e730` test: fix the retry alert's text slice
- `1be2844` fix: F8, expired link and failure
- `b286da6` test: F2b unit (RED)
- `043060e` fix: F2b
- `3888aae` test: Q1 unit (RED)
- `31d43cc` test: /error guard (Q4)
- `50e548b` fix: F8 on the unsubscribe lines (Q1)

fresh3 `main` (not pushed), 7 commits:
- `9b99d9a` test: keyboard spec, skip link (RED)
- `d07f957` test: a11y F8 (RED)
- `d10f1da` test: the hover check leaves out the skip link
- `90b08a2` test: F2b, the stub and the label locators (RED)
- `7460e9f` test: Q1 a11y (RED)
- `df6c909` test: /error keyboard check (Q4)
- `87fb44a` docs: the evidence and 86 a11y records

This SUMMARY's docs commit follows.

## Deviations from Plan

1. **[Orchestrator Q1 answer, mid-run] F8 extended to UnsubscribePanel.** The plan prohibited changing it, and the orchestrator's answer overrode that. The plan's acceptance numbers become: UnsubscribePanel 0 (plan: 2), app total 6 (plan: 8).
2. **[Orchestrator Q4 answer] The /error guards.** They were added as a unit source check and a keyboard test. Both pass on first run, because the fact already held. A mutation proof stands in for the RED.
3. **[Rule 1, found in Task 2's RED] The hover contrast check hung on the skip link** (`d10f1da`). `locator.hover()` waited the whole 120 s test timeout on the clipped sr-only link, so all 7 hover states failed. Task 1's verify ran only the keyboard spec, so this showed up first in Task 2's run. The hover loop now leaves the skip link out. Its focused look has its own axe scan.
4. **[Rule 1] The RED unit test sliced the retry alert's HTML mid-tag.** Fixed in its own commit, `9e2e730`, before the F8 GREEN.
5. **[Rule 1] Locators.**
   - The plan said "focused() predicates match by f.name". But `focused().name` is aria-label or textContent, which is empty for inputs. So `tabToField()` reads the field's live id through its label and matches `f.id` to it.
   - `getByLabel('Gemini key')` also matched the radio "Your own Gemini key". It is now `getByRole('textbox', { name: 'Gemini key', exact: true })`.
6. **[Rule 2] A new record, `a11y/ssr-upstash-stub-commands.json`.** The no-scripts test's afterAll writes the stub's commands there, so the "no write" claim has a record.
7. **[Process] Records restored after each RED run.** `a11y/` records from RED and partial runs were restored by path, never committed. The plan's "both trees clean" preconditions were read as scoped to this plan's files. `.planning/config.json` and `23-ORCH-*.md` belong to others and were never staged.
8. **[Environment] Desktop reboot at about 12:15.** It killed the first Task 3 RED run and the recording. On resume:
   - the work in progress was reviewed and kept;
   - the a11y records from the interrupted runs were thrown away;
   - the Task 3 RED was re-run in full on the pre-F2b build;
   - every committed record comes from the complete closing run.

   The saved typecheck line set was lost with /tmp (see Verification).
9. **[Ruling] The skip link's z-index.** The plan's fallback was z-[100] "if nothing higher exists". Nothing is higher. The toaster is equal, in another corner.

## Authentication Gates

None. No live call: every browser API was mocked, and the stub stood in for Upstash on loopback.

## Known Stubs

None. The Upstash stub is test infrastructure, not a product stub.

## Threat Flags

None beyond the plan's register.
- T-23-122: the skip link keeps the token fragment, and the 8-page test checks `page.url()` is unchanged.
- T-23-123 and T-23-124: the stub and the second server use loopback, an allowlisted environment and their own token, and both stop in afterAll. The run left no server process behind.
- T-23-125: the key field is still a password field, and the sr-proxy key test passes.

## Hand-offs

**Orchestrator:**
- Q1 and Q4 were answered and built.
- Q2: requirements are ONB-01, ONB-02 and PLACE-01, as decided.
- Q3: route A, the loopback stub, is built as planned. Route B was not needed.
- The F8 inventory with final file:line entries is above.

**23-22 (dry run):**
- On the real sign-up site, the first Tab stop should be "Skip to main content".
- On /invite/verify, one Tab and Enter must leave the link usable, with the `#t=` fragment unchanged.
- The unsubscribe refused and server-problem lines are now read once by focus.

**Phase 24 (the person's keyboard and screen-reader pass):**
- F8 is built. The pass should check that these are read once by a real screen reader:
  - the expired-link message;
  - the failure message;
  - the two unsubscribe result lines.
- It should also check how the skip link and the form labels sound.

**23-21 (runbook):**
- The rerun commands now include `tests/a11y/helpers/onboarding-ssr.ts`.
- The no-scripts form test needs only the build output at `../localnodes-onboarding/.output`: no Redis, no keys. It starts and stops its own stub and second server.
- A clean recorded run takes about 4 minutes.

STATE.md, ROADMAP.md and REQUIREMENTS.md are untouched, and no `state.*` verb was run.

## Self-Check: PASSED

- Files exist: `tests/a11y/helpers/onboarding-ssr.ts`, `../localnodes-onboarding/tests/unit/skip-link.test.ts`, `a11y/axe-skip-link-focused.json` and `a11y/ssr-upstash-stub-commands.json`.
- The 7 fresh3 commits are ancestors of HEAD. The 10 onboarding commits are ancestors of `lane/phase-23`, whose tree is clean.
