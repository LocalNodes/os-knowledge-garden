---
phase: 23-self-serve-onboarding
plan: 28
subsystem: onboarding-ui
tags: [nuxt, invite, magic-link, wording-check, footer, privacy, tdd]

requires:
  - phase: 23-02
    provides: POST /api/invite/request and /api/invite/verify, the #t=<token> sign-in link, the ln_invite session
  - phase: 23-24
    provides: the SSR invited state (ln-invited), and its note that the verify page must finish with a full page load
  - phase: 22.1-08
    provides: the Nuxt token file and the tokens.test.ts no-hard-coded-colour rule
provides:
  - app/pages/invite/index.vue (/invite) and app/pages/invite/verify.vue (/invite/verify), built to the approved 23-UI-SPEC sections 1 and 2
  - app/utils/invite-flow.ts, the pages' logic and approved copy (tokenFromHash, requestSignInLink, consumeSignInLink, isPlausibleEmail, INVITE_COPY)
  - route rules for /invite and /invite/verify (ssr true; no-store and no-referrer on the verify page)
  - voiceRules, buyerWords and frameWords run over signupSources and the new mailSources, each failing line naming the list and the file
  - sign-up footer "Open source" (public repository) and "Get help" (mailto:hello@localnodes.xyz) after "Privacy"
  - Tom's TA-2 privacy text, word for word, in the landing Privacy section
affects: [23-19, 23-20, 23-29, 23-14]

actuals:
  tokens: 10700
  tasks: 3
  commits: 6
plan_head_before: 6ac33cb5428395bbe216433905269fd2ca89ec2e
plan_head_after: 8e49072b8ce173e5f83084c5939905aeccc18331

tech-stack:
  added: []
  patterns:
    - "Page logic in a plain app/utils module with $fetch passed in, so a node-environment test covers it with a fake fetcher"
    - "Where nothing in tests/ can mount a component, rules are tested from source (tokens.test.ts precedent): the files that carry the rule are parsed and asserted"
    - "Wording check: each source list has a name, and a FAIL line reads FAIL <file>: <pattern> (<list>: <rule>)"

key-files:
  created:
    - app/pages/invite/index.vue
    - app/pages/invite/verify.vue
    - app/utils/invite-flow.ts
    - tests/unit/invite-flow.test.ts
    - tests/unit/invite-pages.test.ts
    - tests/unit/footer-privacy.test.ts
  modified:
    - nuxt.config.ts
    - scripts/check-landing-claims.mjs
    - tests/fixtures/banned-claims.json
    - tests/unit/landing-claims.test.ts
    - app/components/AppFooter.vue
    - app/components/LandingCTA.vue

key-decisions:
  - "/invite is app/pages/invite/index.vue, not invite.vue (see Deviations 1)"
  - "The verify page finishes with navigateTo('/onboarding', { external: true }), a full page load, so server rendering reads the new cookie (23-24 open item)"
  - "A link with no usable #t=<43 characters> fragment shows the same expired message as a used link, with no request"
  - "Footer and privacy checks read the source, because nothing in tests/ mounts a component"

requirements-completed: [ONB-01, PLACE-01]

duration: about 15 min
completed: 2026-11-08
status: complete
---

# Phase 23 Plan 28: Invite pages, wording check extension, footer and privacy text Summary

**An invited person can now type their address on /invite, see "Check your email", open the link, press "Continue to sign-up" on /invite/verify (the only thing that spends the token) and land on /onboarding with a live invited session; every sign-up page and the Nuxt mail copy is now held to the place, hype and buyer-word rules in the build, and the sign-up footer offers "Open source" and "Get help".**

## Setup notes

- All code is in `~/Code/localnodes/localnodes-onboarding` on local branch `lane/phase-23` (ruling P-2; the plan's `feat/23-28-invite-pages` was not used; nothing pushed, remotes untouched). The onboarding repo has Tommy Cox as git identity already, so no environment overrides were needed.
- Precondition (Task 1) checked read-only: `be22ff3` is an ancestor of HEAD, `app/assets/css/ln-tokens.css` exists, `feat(23-24)` commits are on the branch, tree clean. UI-SPEC status is approved. HEAD before the plan was `6ac33cb`.
- Nothing in `fresh3-p23` besides this SUMMARY was touched. `.planning/config.json` is modified in that clone (not by this plan) and was not staged.

## Accomplishments

- **/invite.** Forced light, one h1 "Use Your Invite", a 640px column, the "Email" field (`type="email"`, `autocomplete="email"`, `inputmode="email"`, paste untouched), a honeypot named `hpField` (off-screen, `aria-hidden`, `tabindex="-1"`, `autocomplete="off"`), one primary button "Send my sign-in link" that is disabled only while its own request runs. On submit: a plausible-address check, then POST `/api/invite/request`. Sent state: h2 "Check your email" takes focus, the fixed reply sentence in a success alert, the field stays filled, "You can send it again in a minute." for 60 seconds, then the link button "Send it again", and a single polite live region that says the reply once and "You can send the link again." once. A bad address shows the "Fix these to continue" summary (focus moves to it, its link focuses the field) and the message under the field. The page never prints the address back, and the sent sentence is a constant, so it is the same for every address (T-23-74). Help link "How we handle your details" goes to `/#privacy`.
- **/invite/verify.** h1 "Your Invite Link", one primary button "Continue to sign-up". The token is read from `window.location.hash` in `onMounted` only, in the exact form the mail carries (`#t=` plus 43 base64url characters). The query string is never read. Nothing is posted on load: `consumeSignInLink` is called from the button handler only. On success the page goes to `/onboarding` with `navigateTo(..., { external: true })`. A refusal (400, or a 200 that is not ok) shows the one expired message in a `role="alert"` box that takes focus, with "Get a new sign-in link" to `/invite`. A server error keeps the button and shows "Something went wrong on our side. Try again in a minute."
- **Route rules.** `/invite` is `ssr: true`; `/invite/verify` is `ssr: true` with `Cache-Control: no-store` and `Referrer-Policy: no-referrer`. A built server was started and curled: `/invite/verify` answered 200 with both headers and its own h1; `/invite` answered 200 with its own h1 and no such headers.
- **Wording check.** `signupSources` now lists both invite pages; a new `mailSources` list holds `server/utils/mail-copy.ts`. `check-landing-claims.mjs` runs frame words, buyer words and every `voiceRules` row (PLACE-01, AI-advisory, Voice, third-party title) over both lists, and over the prerendered `/onboarding`, `/success`, `/cancel`, `/invite`, `/invite/verify` pages when they exist. A hit reads, for example, `FAIL server/utils/mail-copy.ts: near (?:you|me) (mailSources: voice and product rules, PLACE-01: ...)`. All real sources pass (build check: PASS).
- **Footer.** "Code on GitHub" (org page) is now "Open source" to `https://github.com/LocalNodes/os-knowledge-garden`, same `target`, `rel` and hidden " (opens in a new tab)". "Get help" (`mailto:hello@localnodes.xyz`, same classes) follows "Privacy" and precedes "Get early access". Every page uses the default layout, so it shows on every sign-up screen. Verified in the built landing page and in the served `/invite` page. Mail copy carries no repository link (tested).
- **Privacy.** Tom's TA-2 text, copied from `23-RULINGS-1108.md`, is in the "Where" item of the landing `#privacy` section, after the Resend sentence. The component's old "draft for Tom's approval" comment is replaced by a note that the sentence is Tom's and changes only with him.

## Task Commits

All in the onboarding repo on `lane/phase-23`, on top of `6ac33cb`:

1. **Task 1 RED** - `b5073a2` test(23-28): the invite pages read the token from the fragment only, post only on the button, and carry the approved copy
2. **Task 1 GREEN (tracer)** - `dd445b8` feat(23-28): an invited person goes from /invite to the check-your-email state to /invite/verify to /onboarding
3. **Task 2 RED** - `9d2de99` test(23-28): place words and buyer words in a sign-up page or the mail copy fail the check, naming the list and the file
4. **Task 2 GREEN** - `3c5c738` feat(23-28): the wording check covers both invite pages and the Nuxt mail copy, and names the list and the file on a hit
5. **Task 3 RED** - `7606c5d` test(23-28): the sign-up footer says Open source and Get help, and the Privacy section carries Tom's text word for word
6. **Task 3 GREEN** - `8e49072` feat(23-28): the footer says Open source and Get help, and the Privacy section says what we keep at sign-in

The Task 1 GREEN commit also carries two small edits to `tests/unit/invite-pages.test.ts` made after its RED commit (the pages alias the copy as `copy`, so two string expectations were adjusted, and the onMounted check was narrowed to the callback body).

## Verification

Run in `~/Code/localnodes/localnodes-onboarding`:

| Command | Result |
|---------|--------|
| `npx vitest run tests/unit/invite-flow.test.ts tests/unit/invite-pages.test.ts tests/unit/tokens.test.ts` (Task 1) | 3 files, 48 tests (21 + 19 + 8), all pass |
| `npx vitest run tests/unit/landing-claims.test.ts` (Task 2) | 1 file, 176 tests, all pass (165 before, 11 new) |
| `npx vitest run tests/unit/footer-privacy.test.ts` (Task 3) | 1 file, 13 tests, all pass |
| `npm test` (full suite, run after Task 2 and again after Task 3) | after Task 3: **28 files, 801 tests, all pass** (after Task 2: 27 files, 788; before this plan 25 files and 737 tests, which is 801 minus the 64 added here) |
| `npm run build` (after Tasks 1 and 3) | "Build complete", postbuild `node scripts/check-landing-claims.mjs`: `CHECK .output/public/index.html`, `RESULT: PASS` |
| Acceptance greps | `location.hash` in `invite/verify.vue`: 1 (at least 1); `no-referrer` in `nuxt.config.ts`: 1 (at least 1); `github.com/LocalNodes/os-knowledge-garden` in `AppFooter.vue`: 1; `mailto:hello@localnodes.xyz` in `AppFooter.vue`: 1; `mailSources` in the fixture: 1 (baseline 0) |
| `git diff 6ac33cb..HEAD -- package.json package-lock.json` | empty: no new package |

Red evidence: Task 1 tests failed to load (`Cannot find module '~/utils/invite-flow'`); Task 2 had 11 of 176 failing; Task 3 had 10 of 13 failing. Mutation checks on `check-landing-claims.mjs` (restored afterwards, tree clean): taking `mailSources` out of the list made 3 tests fail; deleting the voice-rule line over both lists made 4 fail.

## Tracer gate

Task 1 has no `gate` attribute and an automated-only `<verify>`, so under `end-of-phase` the gate is a re-run, not a checkpoint. After the commit, `tokens.test.ts` and the two new files passed and `npm run build` completed with the claims check `RESULT: PASS`; the built server also answered both pages as described above. "Tracer verified end-to-end - expanding".

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The pages are `invite/index.vue` and `invite/verify.vue`, not `invite.vue` and `invite/verify.vue`**
- **Found during:** Task 1, before writing the pages
- **Issue:** in Nuxt's file routing a page file next to a folder of the same name (`invite.vue` beside `invite/`) is the parent route of the pages in the folder. `/invite/verify` would then render `invite.vue` and show the verify page only inside a `<NuxtPage />` that `invite.vue` does not have, so the entry form would have replaced the link landing.
- **Fix:** `/invite` is `app/pages/invite/index.vue`. A test fails if `app/pages/invite.vue` ever exists. The built server confirmed `/invite/verify` renders its own page.
- **Files modified:** `app/pages/invite/index.vue` (created), `tests/fixtures/banned-claims.json` (signupSources names this path)
- **Commits:** `dd445b8`, `3c5c738`
- **Consequence:** the plan's `files_modified` and artifact list name `app/pages/invite.vue`. Later plans that cite it (a signupSources entry, an a11y scan route list, a grep) need the `invite/index.vue` path. The route is still `/invite`.

**2. [Rule 3 - Blocking] Footer and privacy checks read source; they do not mount `AppFooter`**
- **Found during:** Task 3
- **Issue:** the plan says `footer-privacy.test.ts` "mounts AppFooter (as other component tests do)". No test in `tests/` mounts a component: the vitest environment is node, there is no jsdom or `@vue/test-utils`, and the plan forbids new packages.
- **Fix:** the test parses the footer's `<nav>` out of `AppFooter.vue` (tag, target, attributes, link text including the hidden words) and reads `LandingCTA.vue`'s source, as `tokens.test.ts` does for the tokens. The same style is used for `invite-pages.test.ts`; the pages' logic is covered by `invite-flow.test.ts`. I also confirmed the rendered result in the built landing page and in the served `/invite` page.
- **Files modified:** `tests/unit/footer-privacy.test.ts`, `tests/unit/invite-pages.test.ts`
- **Commits:** `7606c5d`, `b5073a2`

**Total deviations:** 2 auto-fixed (1 bug, 1 blocking).

### Choices and notes (none are bug fixes)

- **Branch name.** `lane/phase-23` instead of the plan's `feat/23-28-invite-pages`, by ruling P-2.
- **mailSources also gets frame words, not only buyer words and voice rules.** The plan names voiceRules and buyerWords; frame words are in the same check for the sign-up pages already, so the mail copy gets them too. No real file hits any of them.
- **A listed source file that is missing is skipped by the script** (as before), so a plan can list a page before building it. A test (`every listed file exists`) fails if a listed path stops existing, so a rename or typo cannot drop a file out of the check silently. 23-19 must add its three form components to `signupSources` only after it creates them, or that test fails.
- **A link without a usable `#t=` fragment** shows the expired message at once and makes no request. The message is the one used for a used or forged link, so it reveals nothing.
- **"Too many tries" is unreachable from the server today.** UI-SPEC section 1 draws a "Too many tries from this connection" state, but `/api/invite/request` answers the same 200 and body to an IP over its limit (T-23-04, 23-02). The page maps an HTTP 429 to that copy (an upstream limit could return one), but the app's own limiter never will. This is a spec and server mismatch, not a page bug; 23-19 or the a11y plan should not expect to drive that state through the real API.
- **Resend of a link while the 60 s wait runs** is not offered (the sentence replaces the button). A second request after the wait restarts the wait.
- **Typography classes.** h1 uses `text-[28px]`, h2 `text-xl`, body `text-base`/`text-sm`, weights 400 and 600, from 22-UI-SPEC's four sizes. No colour literal or palette utility was added (`tokens.test.ts` passes).

## Authentication Gates

None. No real Stripe, Upstash, Resend, Vercel or Coolify call was made. The built server was run on loopback only, and only pages (no API) were requested.

## Known Stubs

None.

## Threat Flags

None beyond the plan's threat model. T-23-59 (token in the verify page): fragment only, no query read, `no-store` and `no-referrer` on the route, POST only on the button, all asserted in `invite-pages.test.ts`. T-23-74 (invite list probing): the sent reply is one constant, the address is never rendered. T-23-SC: no new package (`package.json` and `package-lock.json` unchanged).

## Notes for later plans

- **23-19 (sign-up form, mail template pass):** add `OnboardingForm`-era new components to `signupSources` when they exist; `mailSources` holds only `server/utils/mail-copy.ts`, so add any new mail-copy file to it. The mail copy's `{{{RESEND_UNSUBSCRIBE_URL}}}` placeholder (still open from 23-02, R5 rules a `/unsubscribe` route) passes the wording check; it is a different test's job (the R5 test that no template carries the literal).
- **23-20 (progress and failure pages):** new pages go in `signupSources`; the built-page loop also covers any of them prerendered at `/success`, `/onboarding`, `/cancel`.
- **23-29 (accessibility scans):** the routes are `/invite` and `/invite/verify`. The page file is `app/pages/invite/index.vue`. The expired state can be reached by opening `/invite/verify` with no fragment; the ready state needs `#t=` plus 43 characters (any 43 base64url characters work, nothing is posted until the button is pressed). The sent state needs `/api/invite/request` to answer 200, which it does for any well-formed address, including with an empty invite list. The server-error state needs the request to fail. "Too many tries" cannot be reached from the real server (see the note above).
- **After verify:** the page ends with a full load to `/onboarding`. Later forms should treat a 404 from a gated route as "sign in again" (23-24 note).
- **The T-5 community-site footer** ("Open source" on the Drupal side, already present from 22.1-07) is not part of this plan.
- `STATE.md`, `ROADMAP.md`, `REQUIREMENTS.md` and `.planning/config.json` were not touched, and `requirements mark-complete` for ONB-01 and PLACE-01 was not run, so the orchestrator should do it (both are shared with other plans).

## Self-Check: PASSED

All twelve files exist in the onboarding repo (six created, six modified as listed above). The six commits (b5073a2, dd445b8, 9d2de99, 3c5c738, 7606c5d, 8e49072) are ancestors of `lane/phase-23` HEAD, the onboarding tree is clean, and `git rev-list --count 6ac33cb..HEAD` prints 6.
