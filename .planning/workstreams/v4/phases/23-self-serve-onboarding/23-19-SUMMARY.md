---
phase: 23-self-serve-onboarding
plan: 19
subsystem: onboarding (Nuxt sign-up app)
status: complete
tags: [nuxt, sign-up-form, page-types, byok, promo-code, price-line, mail-template, reply-to, unsubscribe, rfc-8058, hkdf, axe, tdd]
requires:
  - 23-01 (approved canvas and copy)
  - 23-07 (create-checkout body schema)
  - 23-14 (STOPPED_MAIL, REPLY_TO)
  - 23-15 (POST /api/check-code, one refusal message)
  - 23-17 (GET /api/capacity, FULL_MESSAGE)
  - 23-18 (POST /api/ai-key, shared/ai-choice.ts)
  - 23-28 (invite pages, signupSources and mailSources, footer "Get help")
  - 23-30 (POST /api/suggest-topic-types)
  - 23-31 (GET /api/price, setup-mode checkout)
  - 23-33 (description at checkout)
provides:
  - app/components/TopicTypesEditor.vue, AiChoiceField.vue, PromoCodeField.vue
  - app/utils/onboarding-flow.ts (SIGNUP_COPY and the form's server calls, $fetch injected)
  - the full /onboarding form and the "Waiting for Room" state, read during server rendering
  - ln-invite-details page state (invited address and invite code, display only)
  - server/utils/mail-copy.ts renderMail (text and html in the 22.1-07 look), MAIL_COLORS pinned to ln-tokens.css
  - reply_to and html on every POST /emails call
  - server/utils/unsubscribe.ts (sealUnsubscribeToken, openUnsubscribeToken, unsubscribeUrl, unsubscribeHeaders, handleUnsubscribe)
  - POST /unsubscribe?t= (RFC 8058 one-click), List-Unsubscribe and List-Unsubscribe-Post on the invite mail
affects: [23-20, 23-21, 23-22, 23-23, 23-29, 23-32]
tech-stack:
  added: []
  patterns:
    - "Components are mounted in vitest with vue/server-renderer and @vitejs/plugin-vue (both already installed with nuxt), with small stand-ins for Nuxt UI and stubbed useFetch/useState"
    - "Mail html is rendered in code with inline styles; each colour is held equal to its ln-tokens.css role by a test"
    - "A second key from an existing secret: deriveKeyHex (HKDF-SHA256, fixed label) feeds byo-key's sealKey/openKey"
key-files:
  created:
    - ../localnodes-onboarding/app/components/TopicTypesEditor.vue
    - ../localnodes-onboarding/app/components/AiChoiceField.vue
    - ../localnodes-onboarding/app/components/PromoCodeField.vue
    - ../localnodes-onboarding/app/utils/onboarding-flow.ts
    - ../localnodes-onboarding/server/utils/unsubscribe.ts
    - ../localnodes-onboarding/server/routes/unsubscribe.post.ts
    - ../localnodes-onboarding/tests/unit/mail-copy.test.ts
    - ../localnodes-onboarding/tests/unit/unsubscribe.test.ts
    - ../localnodes-onboarding/app/pages/unsubscribe.vue (follow-up)
    - ../localnodes-onboarding/app/components/UnsubscribePanel.vue (follow-up)
    - ../localnodes-onboarding/app/utils/unsubscribe-flow.ts (follow-up)
    - ../localnodes-onboarding/shared/unsubscribe.ts (follow-up)
    - ../localnodes-onboarding/tests/unit/unsubscribe-page.test.ts (follow-up)
  modified:
    - ../localnodes-onboarding/app/pages/onboarding.vue
    - ../localnodes-onboarding/app/components/OnboardingForm.vue
    - ../localnodes-onboarding/app/components/SubdomainPreview.vue
    - ../localnodes-onboarding/app/utils/onboarding-schema.ts
    - ../localnodes-onboarding/app/plugins/invited-state.server.ts
    - ../localnodes-onboarding/server/middleware/launch-gate.ts
    - ../localnodes-onboarding/server/utils/invites.ts
    - ../localnodes-onboarding/server/utils/mail-copy.ts
    - ../localnodes-onboarding/server/utils/retry-stop.ts
    - ../localnodes-onboarding/server/utils/topic-types.ts
    - ../localnodes-onboarding/server/utils/byo-key.ts
    - ../localnodes-onboarding/server/api/invite/request.post.ts
    - ../localnodes-onboarding/nuxt.config.ts
    - ../localnodes-onboarding/vitest.config.ts
    - ../localnodes-onboarding/tests/fixtures/banned-claims.json
    - ../localnodes-onboarding/tests/unit/onboarding-form.test.ts
    - ../localnodes-onboarding/tests/unit/invites.test.ts
    - ../localnodes-onboarding/tests/unit/topic-types.test.ts
    - ../localnodes-onboarding/tests/unit/retry-stop.test.ts
key-decisions:
  - "The unsubscribe GET page is not built: 23-UI-SPEC has no copy for it (h1, button, done and refused lines), and the rules forbid inventing copy. Everything else in Task 3 is built"
  - "The invited address and code reach the page through the gate's existing session lookup and the SSR plugin (ln-invite-details), display only; /onboarding is sent no-store"
  - "The email row follows the UI-SPEC (read-only invited address), not the plan's 'email-free'; with no invited session (launch open, public flow) the field is editable"
  - "Capacity and price are read during server rendering (useFetch), so a full server never flashes the form (UI-SPEC 'Loading (page)')"
  - "A 503 or 404 from the suggest route shows the UI-SPEC fallback line; the server's own 503 sentence (23-30) is never shown"
  - "Code check is the UI-SPEC 'Apply code' button, not on blur; checkout checks the code again"
  - "Mail colours are written out (mail clients have no CSS variables) and pinned to ln-tokens.css roles by a test"
  - "The unsubscribe key is HKDF-SHA256 over inviteHashSecret, label localnodes-unsubscribe-v1; no new config key"
  - "Resend's 404 on the segment DELETE counts as done, so a repeat one-click POST is 200"
patterns-established:
  - "SSR mount tests for Nuxt components without a DOM library (tests/unit/onboarding-form.test.ts)"
requirements-completed: []
duration: about 50 min (onboarding commits 08:34 to 08:48 local, plus verification and axe)
completed: 2026-11-08
actuals:
  tokens: 35700
  tasks: 3
  commits: 8
plan_head_before: df458172c81ad06050113a0acb98eaeb248a633f
plan_head_after: e8d01f1f7c415994745ec4e3e6994e067d1c51dc
---

# Phase 23 Plan 19: Sign-up Form and Mails Summary

**An invited organizer now fills in the whole approved sign-up form: name and address, the invited email (read-only), a description with suggested and editable page types, the AI choice with a one-time key check, and a pilot code that is already filled in. The price line from the Stripe price sits above "Continue to card details", with the save-now, charge-when-live line under it. A full server shows "Waiting for Room" and no way to pay. Every mail now matches its 23-UI-SPEC row in the 22.1-07 look, with reply-to hello@localnodes.xyz. The invite mail carries a sealed 60-day unsubscribe link with RFC 8058 one-click. The one page this plan could not build is the unsubscribe GET page, because the UI-SPEC has no words for it.**

## What was built

**Task 1 (tracer): the form, end to end.**
- `app/utils/onboarding-flow.ts` holds every section 3 string (`SIGNUP_COPY`) and the form's calls, with `$fetch` passed in:
  - `suggestTopicTypes`: fallback on an empty list, a 503 or a 404; "too many" on a 429; the length message on a 400.
  - `checkAiKey`: `{kind, key, billingConfirmed}`. The billing 400 and a 404 keep an earlier key; every other refusal means no key is kept.
  - `applyCode`: shows the server's one message as it comes.
  - `readPrice`.
  - `checkoutBody`: communityName, subdomain, description, topicTypes, aiChoice, code, and email only on the public flow.
  - `startCheckout`: "Check your key before continuing." goes to the key field; a 409 shows the server's words; anything else shows the inline "We couldn't start checkout. Try again in a moment.".
- List rules: `addTopicType` drops case-insensitive duplicates, the five always-included types and anything past 8, and keeps the order. `removeTopicType`; `mergeSuggestions`.
- `onboarding-schema.ts` imports `topicTypeLabelSchema` from `#shared/signup`. It refuses an own-key choice until `keyChecked`, at the key, with the UI-SPEC message. It also checks the empty name and the description length.
- `TopicTypesEditor.vue`:
  - the section h2 and intro, the description field, and the default "Suggest page types" button ("Suggesting…" while it runs);
  - a neutral fallback alert and a danger alert for the 429;
  - labelled rows with an icon-only "Remove ‹type›" button, the "New page type" row with "Add a type" (Enter adds a type), the 8-row limit line and the always-included line;
  - polite announcements, and focus moves after suggest and after remove.
- `AiChoiceField.vue`:
  - renders `AI_CHOICE_COPY` and `aiChoiceNotes(choice)` under the group, so Option 3 shows the ZDR line, then the recall line;
  - an own key gets a `type="password"`, `autocomplete="off"` field that allows paste, "Check key", and for Gemini the billing checkbox;
  - after a good check the value is cleared at once and only the "Key checked" badge and "Replace key" show.
- `PromoCodeField.vue`: collapsed behind "I have a code" (with `aria-expanded`), or open and filled with "Your invite includes this code." for a pilot. "Apply code" shows the accepted line or the server's refusal.
- `OnboardingForm.vue`:
  - the name field with the reworded address preview, the read-only invited email with its help line, and the three components;
  - the price line above the one primary button, and the line under it;
  - an error summary "Fix these to continue" that takes focus, with one link per field;
  - when the price could not be read, a press reads it again and shows it before any checkout;
  - checkout errors show inline, never as a toast.
- `onboarding.vue`:
  - forced light, `max-w-2xl py-16`, title "Name Your Community - LocalNodes";
  - reads `/api/capacity` during server rendering, and any failure counts as full;
  - the full state is h1 "Waiting for Room", a neutral `role="status"` alert with FULL_MESSAGE, and "You haven't been charged.", with no form.
- `SubdomainPreview.vue` uses the UI-SPEC status words and announces "Available" and "Taken…" politely.
- Invited details:
  - `server/middleware/launch-gate.ts` already looks up the session for a gated page. It now also puts `invitedDetails(session)` (address and code only) on `event.context`.
  - `app/plugins/invited-state.server.ts` copies that into `ln-invite-details`, only when the session is live.
  - `nuxt.config.ts` sends `/onboarding` with `Cache-Control: no-store`.
- The three components and the flow file are in `signupSources`.

**Task 2: mails.**
- `mail-copy.ts` `renderMail(parts)` builds both parts.
  - Text: paragraphs, "Label: URL" for the button, the footer, and "Unsubscribe: URL" when the mail has one.
  - Html, in the 22.1-07 look: grey canvas, a white card with a 1px border and 8px radius, "LocalNodes" at the top in 20px/600, 16px body, one brand button, and the footer under the card in 14px `#555555`. No images, and every value is escaped.
  - `MAIL_COLORS` is pinned to `--ui-bg-muted`, `--ui-bg`, `--ui-border`, `--ui-text`, `--ui-primary`, `--ui-text-inverted`, `--color-ln-brand-800` and `--ui-text-muted` in `ln-tokens.css`.
- The invite mail is now the section 12 row: subject "Your LocalNodes sign-in link", the body, the button "Open my sign-in link", the footer and "Unsubscribe". It has no pilot-code line. The stopped mail is unchanged in words and gains its html part.
- `sendInviteMail` and `sendStoppedMail` pass `reply_to: REPLY_TO` and `html`. A test finds every `api.resend.com/emails` caller in `server/` (today `invites.ts` and `retry-stop.ts`) and checks both fields.
- `TOO_MANY_MESSAGE` is the UI-SPEC line, and its test asserts it.
- AppFooter already had "Get help" (`mailto:hello@localnodes.xyz`) after "Privacy" from 23-28. It is unchanged: the grep count is 1, and `footer-privacy.test.ts` covers it.

**Task 3: unsubscribe (server half).**
- `unsubscribe.ts`:
  - seals `{e: address, x: expiry}` with byo-key's AES-256-GCM `sealKey`, under `deriveKeyHex(inviteHashSecret, 'localnodes-unsubscribe-v1')` (HKDF-SHA256, new in `byo-key.ts`, so no new `node:` import line);
  - tokens are base64url and live 60 days (superseded 2026-11-08: links never expire, see Follow-up);
  - `openUnsubscribeToken` returns null for a malformed, flipped, foreign-key or expired token;
  - `unsubscribeUrl(email, {secret})` gives `https://localnodes.xyz/unsubscribe?t=…`, and `unsubscribeHeaders(url)` gives both RFC 8058 headers.
- `handleUnsubscribe`:
  - a bad token gets 400 `{ok:false, message:'Bad Request'}` and no call;
  - with no key or segment configured, 503;
  - otherwise it sends `DELETE https://api.resend.com/contacts/{email}/segments/{segmentId}`, checked against Resend's docs with one ctx7 lookup. A 2xx or 404 gets 200 `{ok:true}`; any other error gets 503;
  - logs carry only "removed", "already removed", "refused", "not configured" or "failed (status N)".
- `server/routes/unsubscribe.post.ts` is POST only, `Cache-Control: no-store`, and reads the form body (`List-Unsubscribe=One-Click`). It is not gated: `gateDecision('/unsubscribe', false)` is `pass`, tested for GET and POST through the real middleware.
- `sendInviteMail` requires `unsubscribeSecret` (`config.inviteHashSecret` in the request route). It sends `List-Unsubscribe <url>` and `List-Unsubscribe-Post: List-Unsubscribe=One-Click`, with the same URL as the footer link. The placeholder constant and its comment are deleted.

## Verification

| Check | Result |
|---|---|
| Task 1 verify: `npx vitest run tests/unit/onboarding-form.test.ts tests/unit/tokens.test.ts` | 2 files, 62 passed (after the axe fix: onboarding-form has 56) |
| Task 2 verify: `npm test && npm run build` | pass; postbuild claims `RESULT: PASS` |
| Task 3 verify: `npx vitest run tests/unit/unsubscribe.test.ts tests/unit/invites.test.ts tests/unit/launch-gate.test.ts && npm test` | pass |
| Full vitest at the end | **36 files, 1273 passed** (baseline 1181 in 34 files) |
| `npm run build` | Build complete; postbuild `RESULT: PASS` |
| `npm run check:claims` | `RESULT: PASS` |
| `npm run typecheck`, `error TS` lines | **38** (baseline 40). The old OnboardingForm's 2 are gone; no new error. `byo-key.ts`'s existing node:crypto line only moved column |
| `grep -c 'Continue to card details' app/components/OnboardingForm.vue` | 1 (see Deviation 7) |
| `grep -c 'mailto:hello@localnodes.xyz' app/components/AppFooter.vue` | 1 |
| Non-comment `RESEND_UNSUBSCRIBE_URL` lines in mail-copy.ts | 0 (baseline 1) |
| `List-Unsubscribe-Post` in invites.ts + unsubscribe.ts | 1 + 3 |
| `git diff df45817..HEAD -- package.json package-lock.json` | empty: no new package |
| Served checks (built server, loopback) | `/onboarding` with launch open and no Redis: 200, `cache-control: no-store`, h1 "Waiting for Room", `role="status"` alert. `POST /unsubscribe?t=garbage` (form body): 400 `{"ok":false,"message":"Bad Request"}`, log `unsubscribe: refused`. `GET /unsubscribe`: 404 (no page, see Known Stubs) |

**Mutation checks** (restored afterwards):
- The recall test fails when the notes always render the openrouter lines, and fails when they never render.
- Removing the expiry check fails 2 unsubscribe tests.
- Changing the HKDF label fails 1 unsubscribe test.

**Red evidence:**
- Task 1: the test file failed to load (`Cannot find module '~/utils/onboarding-flow'`). The implementation was set aside for the run, then restored.
- Task 2: 20 failed of 121 in the four files.
- Task 3: the module was missing, and the invite header was the placeholder.
- Axe fix: 2 failed of 56.

## Accessibility (axe-core 4.13, wcag2a/aa, wcag21a/aa, wcag22aa)

The onboarding repo has no axe or Playwright. The plan's own checks are source tests: forced light, token classes (`tokens.test.ts`), no CAPTCHA, paste allowed, one primary button. Those are in `onboarding-form.test.ts`.

As extra evidence, I ran fresh3's existing `@axe-core/playwright` and Chromium (no install) against the built app on loopback:
- The full-server state, on the real build with launch open.
- Both mails, as html.
- 14 form states. For these, a scratch build forced the room read to "room"; that one-line patch was reverted before any commit, and `git status` was clean. The client calls were answered with `page.route`. The states:
  - start;
  - error summary;
  - page types suggested, row removed, fallback, rate limited;
  - AI Gemini and AI OpenRouter;
  - key failed and key checked;
  - code open, accepted and rejected;
  - checkout could not start.

The JSON is in `a11y/23-19-*.json`.

| Scan | Serious or critical |
|---|---|
| First pass, all 14 form states | 1 or 2 each: `label` (critical) on Reka's hidden radio/checkbox input; `nested-interactive` (serious) on the Gemini checkbox; `target-size` (serious) on the error-summary link |
| After fix `e8d01f1`, with the mouse moved off the button | **0 in all 14 form states** |
| Full state, invite mail, stopped mail | **0** (21, 12 and 10 passes) |
| Remaining, mouse over the primary button | `color-contrast` 3.49:1 on Nuxt UI's `hover:bg-primary/75`. The theme does this app-wide, not just this form; logged in `deferred-items.md` for 23-29 or the orchestrator (`a11y/23-19-hover-*.json`) |

No keyboard or screen-reader pass was done here (23-29).

## Commits (onboarding repo, branch lane/phase-23, not pushed)

1. `c966553` test: Task 1 RED (form, components, mounted states, recall line).
2. `7bfa879` feat: Task 1 GREEN (tracer).
3. `9b2ca66` test: Task 2 RED (mail rows, look, reply-to, too-many line).
4. `0a64b77` feat: Task 2 GREEN.
5. `2b8a228` test: Task 3 RED (token, HKDF, one-click POST, headers, placeholder, gate).
6. `98ef354` feat: Task 3 GREEN, server half.
7. `3a68ac1` test: RED for the axe findings.
8. `e8d01f1` fix: the axe findings.

`git rev-list --count df45817..HEAD` = 8.

## Tracer gate

Task 1 has no `gate` attribute and its `<verify>` is automated only. So under `end-of-phase` the gate is a re-run: 2 files and 62 tests passed after the commit. The built server then served the full state as described. Tracer verified end to end; I went on to the next tasks.

## Deviations from Plan

**1. [Blocked copy] The unsubscribe GET page (`app/pages/unsubscribe.vue`) is not built.**
- The plan asks for a forced-light page with one h1, one primary button that POSTs, and a polite result region.
- 23-UI-SPEC, 23-RULINGS-1108 (R5 says only "a one-button confirmation"), 23-ORCH-OUTBOX and LANDING.md give no words for it. Under the rule against inventing copy, it stops here.
- Everything else in Task 3 is built and tested. Until the page exists, the footer "Unsubscribe" link in the invite mail opens a 404. The mail client's one-click unsubscribe (the List-Unsubscribe-Post header) works.
- Recorded as window 41 in `.planning/WINDOWS.md`. Window 39 (the placeholder) is marked fixed.
- The strings needed are listed under Hand-offs.

**2. [Rule 3, outside the file list] Invited details reach the page.** Two parts of the plan need the session on the client: "A pilot session's code pre-fills the code field" and the UI-SPEC's read-only Email row. No route returned the session, and the SSR plugin copied only a boolean.
- `launch-gate.ts` now puts `invitedDetails(session)` (address and code only) on `event.context`. It does this where it already looks the session up.
- `invited-state.server.ts` copies those into `ln-invite-details` only when `invited === true`.
- The server never reads them back; every gated route still re-checks the cookie.
- Added `invitedDetails` to `invites.ts`, and `Cache-Control: no-store` on `/onboarding` (Rule 2: the payload holds the address).
- Limit: the gate only looks up the session when it would refuse, so with `NUXT_LAUNCH_OPEN=true` the form shows an editable email field. That keeps the public branch working. create-checkout still uses the session's address when there is one.

**3. [UI-SPEC wins] The email row.** The plan says the form is "email-free". The UI-SPEC row "Email field (read-only)" and its tab order are built instead.

**4. [UI-SPEC wins] "Apply code" button, not a check on blur.** The UI-SPEC has the button. Checkout checks the code again on submit.

**5. [Rule 1, a11y] Fixed two axe findings in my own components (`e8d01f1`).**
- No `name` on the UFormFields around the radio group and the checkbox. With a name, Reka adds a hidden native input with no label.
- `inline-block py-1` on the error-summary links (24px target).

**6. [Test tooling] `vitest.config.ts` now loads `@vitejs/plugin-vue`.** It is already in `node_modules` as a dependency of nuxt, but `package.json` does not list it. Nothing was installed. If a future lockfile change drops it, the mount tests fail to load and say so.

**7. [Acceptance grep] "Continue to card details" lives in `onboarding-flow.ts` (`SIGNUP_COPY.submit.button`).** The form binds `submitLabel(submitting)`. The grep on `OnboardingForm.vue` finds 1 because the file's header comment names the button. The rendered test checks the text appears exactly once.

**8. [Rule 3, outside the file list] Two more server files.**
- `server/utils/byo-key.ts` gains `deriveKeyHex`, so `unsubscribe.ts` needs no `node:` import of its own.
- `server/api/invite/request.post.ts` passes `unsubscribeSecret: config.inviteHashSecret`.
- `InviteMail.promoCode` is still passed by `handleInviteRequest`, but the mail no longer uses it. This is dead data, left for a later clean-up.

**9. Not built, on purpose:**
- No billing mail and no billing wording (B-1 is PENDING).
- No "room is available" mail builder (no sender exists).
- No charge-at-ready, declined or 3DS path.

**10. Small wording consequences:**
- The old page meta description ("…knowledge garden…") is dropped. The UI-SPEC gives no description, so none was invented.
- The `e.g., Cascadia Bioregion` placeholder is gone (a place, and placeholders carry no meaning per the UI-SPEC).
- A one- or two-letter name gets "Enter a name for your community.", the only name row in the UI-SPEC.

## Authentication Gates

None. No Stripe, Resend, Upstash, Gemini, OpenRouter, Coolify or GitHub call was made. Servers ran on loopback only.

## Known Stubs

| File | What | Why |
|---|---|---|
| `../localnodes-onboarding/app/pages/unsubscribe.vue` (missing) | GET `/unsubscribe` 404s | No approved copy (Deviation 1). Window 41 |

Resolved in the Follow-up below: the page is built (`903b73e`), and WINDOWS.md #41 is fixed.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: new endpoint | server/routes/unsubscribe.post.ts | Unauthenticated POST that removes an address from the Resend segment. T-23-100 and T-23-101 cover it: sealed token, HKDF key, 60-day expiry, one fixed refusal, GET removes nothing |
| threat_flag: page payload | app/plugins/invited-state.server.ts | The invited address and code are now in the `/onboarding` SSR payload for the cookie holder. The page is no-store, and the values are display only |

## Hand-offs

**Orchestrator / Tom (copy needed, blocks the GET page):** the unsubscribe page needs approved strings for:
1. the browser title and h1;
2. one intro line (it must not show the address);
3. the primary button label and its working label;
4. the done line (polite region);
5. the line for an expired or broken link;
6. the line for "couldn't do it right now".

Then a small plan builds `app/pages/unsubscribe.vue`:
- forced light, `max-w-2xl py-16`;
- reads `t` from the query and POSTs it to `/unsubscribe?t=` on the button only;
- route rule `'/unsubscribe': { ssr: true, headers: { 'Cache-Control': 'no-store', 'Referrer-Policy': 'no-referrer' } }`;
- add the page to `signupSources`.

**23-20 (progress and failure pages):**
- `/api/capacity` and `/api/price` are now read during server rendering, so `page.route` mocks cannot answer them on a first load. Either load another page first and client-navigate to `/onboarding` (useFetch then runs in the browser), or give the dev server a Redis and price.
- Set `ln-invite-details` to show the read-only email and a pre-filled code.
- `SubdomainPreview` and the form's copy are in `onboarding-flow.ts`; reuse `SIGNUP_COPY` rather than restating it.
- The sign-up mounts in `onboarding-form.test.ts` show how to render a component without a DOM library.

**23-21 (runbook):**
- The unsubscribe link is sealed under `NUXT_INVITE_HASH_SECRET`. Rotating it breaks every unsubscribe link already sent, as well as the invite hashes. An empty value now makes `sendInviteMail` refuse to send.
- `NUXT_RESEND_SEGMENT_ID` must be the early-access segment. Without it, one-click answers 503.
- The Resend DELETE contact-from-segment call is unproven live.

**23-22 (dry run):**
- Send one invite mail to a test address. Check that Gmail shows the "Unsubscribe" header link and that its one-click removes the contact from the segment in the Resend dashboard.
- Check the html renders with images off and the reply-to is hello@localnodes.xyz.
- Check the price line shows above the button on the real Stripe price.

**23-23:** nothing new. The recall line and its mounted test are in place. Remove both when todo `2026-11-08-openrouter-member-recall` closes.

**23-29 (a11y):**
- 14 form states pass axe on a scratch build; the JSON is in `a11y/23-19-*.json`.
- Open finding: the primary button hover contrast (theme-wide, `deferred-items.md`).
- Keyboard and screen-reader passes are not done.
- The form's live regions: one polite region in the form; one each in TopicTypesEditor, AiChoiceField and SubdomainPreview.

**B-1 plans (23-32 and the declined and 3DS mails):**
- Build each new mail with `renderMail({subject, before, button, after})`. A customer mail has no `unsubscribeUrl`; a mail to the early-access list does.
- Send with `reply_to: REPLY_TO` and `html`. `mail-copy.test.ts` fails if a new `api.resend.com/emails` caller lacks either, and its file list (`invites.ts`, `retry-stop.ts`) must grow with the new sender.
- Add each mail as a row in the table-driven test once its copy is signed off.

**Not done here, by rule:** STATE.md, ROADMAP.md and REQUIREMENTS.md are untouched. No `state.*` or `requirements mark-complete` verb was run. ONB-04, ONB-06, ONB-07 and PLACE-01 are for the orchestrator.

## Self-Check: PASSED

- The created files exist in the onboarding repo: TopicTypesEditor.vue, AiChoiceField.vue, PromoCodeField.vue, onboarding-flow.ts, unsubscribe.ts, routes/unsubscribe.post.ts, mail-copy.test.ts and unsubscribe.test.ts.
- All 8 commits are ancestors of `lane/phase-23` HEAD `e8d01f1`. The onboarding tree is clean.
- Nothing was pushed, and no remote was touched.

## Follow-up (2026-11-08)

The open part of 23-19: the unsubscribe page, links that never expire, the `@vitejs/plugin-vue` pin and WINDOWS.md #41. It is built on the orchestrator's answers under "(23-19)" and "(23-20)" in `23-ORCH-INBOX.md` and the UI-SPEC rows "Unsubscribe page" and section 4 "Empty (no session)".

### What was built

**Links never expire.**
- `server/utils/unsubscribe.ts`: a token is now the address and the list name (`{e, s: 'early-access'}`), sealed as before (AES-256-GCM, HKDF-SHA256 from `inviteHashSecret`, label `localnodes-unsubscribe-v1`), with no expiry field. `UNSUBSCRIBE_TTL_SECONDS` and every `now` parameter are gone.
- A token in the first format (`{e, x}`) still opens, and its `x` is ignored, so links already built in tests or mails keep working.
- A token whose `s` is any other list is refused.
- The list is a name, not the Resend segment id. The removal goes to the segment configured now (`NUXT_RESEND_SEGMENT_ID`), so a link keeps working if the segment is ever replaced.
- Tests:
  - the payload is exactly `{e, s}`;
  - a token still opens ten years on (fake timers);
  - a first-format token opens with a future, past and 1970 expiry;
  - a current-format token sealed on 2000-01-01 opens;
  - a long-expired first-format token gets 200 and one DELETE through `handleUnsubscribe`.

**The `/unsubscribe` page.**
- The files:
  - `app/pages/unsubscribe.vue` owns the token and the one POST;
  - `app/components/UnsubscribePanel.vue` shows the state;
  - `app/utils/unsubscribe-flow.ts` holds `UNSUBSCRIBE_COPY`, `tokenFromQuery` and `postUnsubscribe`;
  - `shared/unsubscribe.ts` holds the token shape, used by both the server and the page, so the page bundle never imports `node:crypto`.
- The copy is the UI-SPEC rows, word for word: the h1 and browser title "Unsubscribe" ("Unsubscribe - LocalNodes"), the intro, the button and "Unsubscribing…", the done line, the "link doesn't work" line and the server-problem line. The address is never shown.
- **Opening the page sends nothing.** A missing or malformed `t` shows the "link doesn't work" line straight away, with no request. A token-shaped `t` shows the intro and the button. Only the button's POST (`POST /unsubscribe?t=`) or the mail client's RFC 8058 one-click POST removes the address.
- **Server answers:**
  - 400 shows the "link doesn't work" line, with no button.
  - 503, any other error or no answer shows the server-problem line, and the button stays so it can be tried again.
  - 200 shows the done line, with no button.
- **Accessibility and look:**
  - forced light;
  - token classes only;
  - one h1 and a 640px column;
  - focus moves to the result line after the POST (the error lines are `role="alert"`, the same as `/invite/verify`);
  - one polite live region, which says "Unsubscribing…" while the POST runs.
- **Route rule:** `/unsubscribe` is server-rendered and sends `Cache-Control: no-store`, `Referrer-Policy: no-referrer` and `X-Robots-Tag: noindex`. The token is in the query string, so the page must not leak it in a Referer header. The page passes the closed launch gate.
- The page, the panel and the copy file are in `signupSources`, so `check:claims` scans them. A planted "DAO" in the copy file failed the check, and it passed again once the word was removed.

**23-20 copy (orchestrator answer A).**
- `/success` with no session now reads h1 "Nothing to Show Here" and the body "There's nothing to show yet. Open the sign-in link from your email to set up your community's site.". It keeps the "Back to the home page" link.
- The body moved from the template into `SUCCESS_COPY.progress.emptyBody`.
- "About 1 minute left." and "(opens another site)" are unchanged, as approved.

**Pin.** `@vitejs/plugin-vue` is now an exact devDependency at `6.0.10`, the version already in the lock. Only package.json and the lock root's devDependencies changed.

### Not done, waiting on the orchestrator

- **`@types/node` was not added.** Answer B says to read the Node major Vercel runs from `engines`, a Vercel config or `.nvmrc`, and to stop and ask if no file states it. None does:
  - the onboarding repo has no `engines` in package.json or in the lock root (`packages[""]`);
  - it has no `.nvmrc`, `.node-version`, `vercel.json` or `.vercel/`;
  - nuxt.config.ts sets no Nitro preset or runtime;
  - CLAUDE.md and the README say only "deployed to Vercel".

  The lane's own Node is v24.21.0, but that is the dev machine, not Vercel. The typecheck count stays at 35.
- **Point 2 of the 23-20 answer has no next-step sentence.** A failure that is not retryable and not stopped shows only the section 5 alert: the h1 "Setting Up Your Site", then "Setting up your site didn't finish. You haven't been charged.", then one reason sentence. Neither the alert line nor any of the 14 reason sentences says what happens next, and nothing was invented. The exact texts are in the hand-back report.

### Verification

| Check | Result |
|---|---|
| vitest, onboarding repo | **1327 passed in 37 files** (baseline 1299 in 36) |
| `npm run build` | exit 0 |
| `npm run check:claims` | RESULT: PASS |
| `npm run typecheck`, `error TS` lines | **35** (baseline 35) |
| RED runs | token: 6 failed of 29; empty state: 2 failed of 67; page: the module did not exist |
| axe, `--project onboarding` on the dev server with `NUXT_LAUNCH_OPEN=true` | **26 passed** (22 before plus 4 unsubscribe states) |
| Clean clone, `npm ci --ignore-scripts` | added 1050 packages, the lock was unchanged afterwards, and `@vitejs/plugin-vue` resolves to 6.0.10 |
| Lock package keys | **1240 before and 1240 after** (`903b73e` and `eb25e10`); no package added |
| Served checks (built server, port 3101, no env, so the launch gate is closed) | `GET /unsubscribe?t=garbage`: 200 text/html (the page). `POST /unsubscribe?t=garbage`: 400 application/json `{"ok":false,"message":"Bad Request"}` with `Cache-Control: no-store`. An RFC 8058 form-body POST with a token-shaped but unsealed `t`: 400 JSON. `GET /onboarding`: 302 to `/#early-access`, which shows the gate is closed. So the POST reaches the route, not the page renderer, and no Resend call is made. |

The clean-clone check ran in a `git clone --no-hardlinks` of the onboarding repo in the scratchpad, on `lane/phase-23` at `eb25e10`. The clone was deleted afterwards. The dev server was stopped after the axe run, and ports 3000 and 3100 are free.

**axe** (axe-core 4.13, wcag2a/aa, wcag21a/aa, wcag22aa):
- **0 violations of any impact and 0 incomplete in all four new states:** `axe-unsubscribe-default.json`, `-done.json`, `-broken-link.json` and `-server-problem.json`.
- `axe-success-no-session.json` was rescanned with the new h1: 0 violations.
- The default state also checks that loading the page sends no POST to `/unsubscribe`. The done, broken-link and server-problem states check that focus is on the result line.
- The other 21 rescans differed only in their timestamp and were restored, not committed.

### Commits

Onboarding repo, branch `lane/phase-23`, not pushed:
1. `1be3878` test: a link never expires; a first-format link with an expiry still works (RED)
2. `ee15e15` feat: token is the address and the list, with no expiry (GREEN)
3. `baed129` test: the /success empty state reads the approved 23-20 row (RED)
4. `9306b25` feat: Nothing to Show Here and the sign-in-link body (GREEN)
5. `a52a42d` test: the /unsubscribe page states; opening it never unsubscribes (RED)
6. `903b73e` feat: the /unsubscribe page, panel, copy, shared token shape and route rule (GREEN)
7. `eb25e10` chore: pin `@vitejs/plugin-vue` 6.0.10

fresh3 main:
- `a4c8f92` test: the axe spec gains the four unsubscribe states and the new empty-state h1, with 5 JSON files.
- The docs commit carrying this section and WINDOWS.md #41, now fixed.

### Deviations

- **[Rule 2] `Referrer-Policy: no-referrer` and `X-Robots-Tag: noindex` on `/unsubscribe`.** Unlike `/invite/verify`, this token is in the query string, and the header and footer link to other sites.
- **[Rule 3] The "no new config key" test now reads only the `runtimeConfig` block.** The new route rule names `/unsubscribe` in nuxt.config.ts, and no config key was added.
- **The token carries a list name (`early-access`), not the segment id.** The brief says "the address plus the segment". A name keeps old links working if `NUXT_RESEND_SEGMENT_ID` changes, because the removal always goes to the segment configured now.
- **The 23-20 copy change is under the 23-19 scope.** The brief and the inbox say "the 23-19 follow-up applies any change in the same pass".

### Hand-offs

- **23-21 (runbook):** links never expire now, so rotating `NUXT_INVITE_HASH_SECRET` is the only thing that stops the links already sent. It also breaks the invite hashes, as before.
- **23-22 (dry run):** open the footer Unsubscribe link in a browser. Check that the page loads with no change to the contact, then press the button and check that the contact leaves the segment in the Resend dashboard.
- **23-29 (a11y):** the four unsubscribe states pass axe. Keyboard and screen-reader passes are not done.

STATE.md, ROADMAP.md and REQUIREMENTS.md are untouched, and no `state.*` verb was run. 23-19 is not ticked here; the orchestrator ticks it.

### Self-Check (follow-up): PASSED

- `app/pages/unsubscribe.vue`, `app/components/UnsubscribePanel.vue`, `app/utils/unsubscribe-flow.ts`, `shared/unsubscribe.ts` and `tests/unit/unsubscribe-page.test.ts` exist in the onboarding repo.
- All 7 onboarding commits are ancestors of `lane/phase-23` HEAD `eb25e10`, and the onboarding tree is clean.
- Nothing was pushed, and no remote was touched.

## Security follow-up (2026-11-09): early-access fails closed

Source: the orchestrator's hand-off from 22.1's security audit (23-ORCH-INBOX, "/api/early-access fails open"). The anonymous `POST /api/early-access` (22.1-04) adds a Resend contact behind a limit of 5 per hour per IP in Upstash Redis. If Redis was unreachable or not configured, the route's `catch` returned `true`, so the limit failed open and sends were unbounded.

### What changed

- **Fails closed.** `handleEarlyAccess` (`server/utils/early-access.ts`) now catches any limiter error. It refuses with 503 and `SERVER_ERROR_MESSAGE` from `shared/ai-choice.ts`: "Something went wrong on our side. Try again in a minute." This is the same row the invite pages use, and the same 503 convention as `/api/ai-key` (`byo-key.ts`). Nothing is sent: no Resend call and no contact add. The log line is `early-access: rate limit unavailable, nothing sent`. The limit is checked before the honeypot, so a bot gets the same 503.
- **Testable wiring.** The new `earlyAccessLimiter(getRedis)` wraps `allowRequest`. The route passes `() => useRedis()`, so "not configured" (`useRedis()` throws) and "unreachable" (the client throws) both reject and are both refused. The route's fail-open `try`/`catch` is gone.
- **Client IP.** New `server/utils/client-ip.ts` `trustedClientIp(headers, socketAddress)` returns `x-real-ip` through `ipAddress()` from `@vercel/functions`, which is already a dependency (3.11.0). Without that header it returns the socket address. It never returns an `X-Forwarded-For` value. Only the early-access route uses it.
- The onboarding `CLAUDE.md` line that said the limit fails open now describes the new behaviour.

### Interpretation: "read" versus "increment"

`allowRequest` makes one count read: `INCR`, which returns the count. That error now propagates and refuses. The `TTL` read and the `EXPIRE` write after it stay deliberately swallowed. That is the earlier Codex P2 repair design, where the next request repairs a missing TTL. `allowRequest` is also shared with the invite-request limiter, which already fails closed. A `TTL` failure after `INCR` has answered can't lift the limit, because the count still decides. A test proves this: with `TTL` throwing, 8 requests give five 200s, then three 429s, and exactly five Resend fetches. "Redis throws on read" is tested as Redis being unreachable, with every command throwing, so the count can't be read.

### Why x-real-ip (sources)

- h3 1.15.11 `getRequestIP(event, { xForwardedFor: true })` returns the first `X-Forwarded-For` value (`node_modules/h3/dist/index.mjs:353`). A client controls that value wherever a proxy appends to the header.
- Vercel docs, Request headers (https://vercel.com/docs/headers/request-headers, read 2026-11-09):
  - Vercel overwrites `x-forwarded-for` "and do[es] not forward external IPs. This restriction is in place to prevent IP spoofing."
  - `x-real-ip` "is identical to the `x-forwarded-for` header".
  - `x-vercel-forwarded-for` is the same value. The docs offer it for the case of another proxy on top of Vercel, and LocalNodes has none.
- `@vercel/functions` `headers.d.ts`: `IP_HEADER_NAME = "x-real-ip"`, documented as "Client IP as calculated by Vercel Proxy". `ipAddress()` reads exactly that header.
- Honest scope: by those docs, the old first-XFF read was probably already the real client IP on Vercel. The change removes the dependence on that overwrite. It also closes the hole off Vercel, where the fallback is the socket address, never XFF.

### Verification (onboarding `lane/phase-23`)

- **RED** `da4b7c1`: new `tests/unit/early-access-fail-closed.test.ts`. It failed to load, because `server/utils/client-ip.ts` didn't exist yet. The mutation run below supplies the assertion-level failures.
- **GREEN** `5137484`: the fix. It also narrowed the two source guards, which are part of the test file: `readBody(...).catch` is allowed, and comment lines are ignored.
- **Tests:**
  - Redis unreachable, `INCR` throwing, and Redis not configured each give a generic 503, no Resend fetch, no background work and the log line.
  - A rejecting limiter is refused, and the honeypot path is refused.
  - With Redis working, requests get 200 ×5, then 429.
  - A spoofed leading `X-Forwarded-For` with 4 different values gives one key, `hashIp('1.2.3.4')`.
  - Without `x-real-ip`, the socket address is used and XFF is ignored.
  - Two source guards cover the route.
- **Mutation sweep**, scripted with one mutant at a time. Each file was restored from a saved copy and checked byte-equal afterwards. Output: `pristine: rc=0`, then `caught 7 of 7; anchor errors: 0`. The mutants:
  - M1 is the old route fail-open, put back. It fails the route source guard.
  - M2 makes the handler `catch` allow.
  - M3 makes the limiter swallow errors.
  - M4 returns 429 instead of 503.
  - M5 makes `trustedClientIp` take the first XFF value.
  - M6 puts `getRequestIP` back in the route.
  - M7 falls back to XFF off Vercel.
- **Full vitest:** 1978 passed in 46 files. The baseline was 1966 in 45; the new file has 12 tests.
- `npm run build`: passes, and the postbuild claims check passes.
- `npm run check:claims`: PASS.
- `npm run typecheck`: 16 errors, the same as the baseline. The only diff is the existing `$fetch` options error in `early-access.post.ts`, which moved from line 22 to line 18. That line is unchanged.
- Nothing was pushed, no remote was touched, and no live call was made. The onboarding tree is clean.

### Open question

`server/api/invite/request.post.ts` and `server/api/suggest-topic-types.post.ts` still key their limits on h3's first `X-Forwarded-For` value. They were left alone because the brief scoped this fix to early-access, and a review round is reading the repo. Switching them is a two-line change each: `trustedClientIp(event.headers, event.node.req.socket?.remoteAddress)`.
- **Open question resolved (2026-11-09, coordinator: yes).** `/api/invite/request` (RED `01effc1`, GREEN `c80f9f9`, both `(23-28)`) and `/api/suggest-topic-types` (RED `6b21405`, GREEN `b69677b`, both `(23-19)`) now use `trustedClientIp`. Each has a spoofed-XFF test that gives one key, a control with two real IPs that gives two keys, and a route source guard. The RED commits failed only on the source guard; the key tests pass on the helper either way. Mutation run: `caught 4 of 4; anchor errors: 0`: each route put back to `getRequestIP`, and the helper taking the first XFF value against each file. Full vitest: 1984 passed in 48 files. Build and `check:claims` pass. Typecheck: 16, the same errors, with the existing `Redis`/`InviteRedis` TS2322 in `invite/request.post.ts` moved from line 13 to line 15.
