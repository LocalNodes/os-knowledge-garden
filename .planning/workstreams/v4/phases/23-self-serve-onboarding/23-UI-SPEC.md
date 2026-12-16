---
phase: "23"
slug: "self-serve-onboarding"
status: approved
cites: "22-UI-SPEC.md"
created: "2026-11-07"
reviewed_at: "2026-11-08"
scope: "Phase 23 screen-level delta of the v4.0 design contract (D-24, DES-01): sign-up, invite, progress, failure, welcome, guide, terms, report and takedown"
token_values: "22-UI-SPEC.md Part 1, pending 22.1-08 (the generated ../localnodes-onboarding/app/assets/css/ln-tokens.css does not exist yet)"
---

# Phase 23 UI Design Contract (delta of 22-UI-SPEC.md)

> **This is a delta.** It cites `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-UI-SPEC.md` (DES-01) by part name and adds components and copy only. It changes no token (Part 1), type size or weight (Typography), copy rule (Part 6) or accessibility rule (Part 5). Anything here that seems to conflict with `22-UI-SPEC.md` is a mistake in this file, and `22-UI-SPEC.md` wins.
>
> **What Tom is asked to review (TA-1):** screens, wording and states. Not colour. The canvas (`23-CANVAS.html`) draws every colour from the `22-UI-SPEC.md` Part 1 values, because the 22.1 token file for the sign-up site (22.1-08) is not merged yet. When it is, the palette changes through the token source and no screen in this file changes.

## Scope

**In:** the Nuxt sign-up site task-flow pages (`/invite`, `/invite/verify`, `/onboarding`, `/success`) and four Drupal pages on the new community site (`/guide`, `/terms`, the register-form consent line, `/node/{nid}/report-problem` with its takedown confirmation), plus the mails the sign-up site sends (invite link, stopped and not charged, update your card, confirm your card, room is available, and B-1's card declined and confirm your payment), the words of the two mails the new site sends (organizer welcome, report notification), and the one privacy sentence for the landing page.

**Out:** the landing page (22.1), anything Phase 22 already specified, and the look of every mail (the 22.1-07 template).

**Rules this delta restates, because the Phase 23 plans build from it (not changes):**

| Rule | Source |
|------|--------|
| Task-flow pages are forced light, a 640px single column (`UContainer` with `max-w-2xl`), 64px vertical padding | 22-UI-SPEC Part 1 "Dark mode" and Part 2 "Nuxt onboarding app" |
| One primary (solid teal) button per screen, labelled verb plus noun; buttons are not disabled to signal a missing input, only while their own request is in flight | Part 3 "Primary action rule" |
| Errors appear on submit, with an error summary headed "Fix these to continue", focus moved to it | Part 3 "Form validation" |
| No puzzle CAPTCHA anywhere; paste works in every code, email and key field (SC 3.3.8) | Part 5 rule "Accessible authentication" |
| "community" for any shared purpose; never a place; no buyer words on sign-up screens | Part 6 "Community, never place" (D-22, PLACE-01) |
| Four sizes (16, 14, 20, 28), two weights (400, 600) | Typography |
| 44px minimum target for every control | Spacing Scale exceptions |

**Decision recorded here for Tom to confirm at TA-1: page titles are Title Case.** `22-UI-SPEC.md` Part 6 (Tom, 2026-11-07) makes the browser title and the h1 of every page Title Case, and keeps buttons, labels, alerts, in-page headings (h2 and below) and body copy in sentence case. Part 7 and the Phase 23 research were written before that ruling and quote sentence-case titles such as "Your community's site is ready". This delta applies Part 6: the h1 is "Your Community's Site Is Ready". Each affected row keeps the Part 7 string as "Source copy (Part 7)", so nothing is lost, and the words are identical apart from capitals.

## Screen inventory

| # | Screen | Where | Route | States drawn on the canvas |
|---|--------|-------|-------|----------------------------|
| 1 | Invite entry | Nuxt, public (not gated) | `/invite` | empty, filled, sending, error (address), error (too many tries), sent, sent with resend available |
| 2 | Link landing | Nuxt, public | `/invite/verify` | ready, working, expired or used |
| 3 | Sign-up | Nuxt, invited session | `/onboarding` | start, page types (suggesting, suggested, fallback), AI choice (default, Gemini key, OpenRouter key, key checked, key failed), coupon (collapsed, open, accepted, rejected), error summary, full server |
| 4 | Progress | Nuxt | `/success` waiting | waiting |
| 5 | Failure and retry | Nuxt | `/success` failed | failed with retry, retrying, failed (reason unknown) |
| 6 | Stopped | Nuxt | `/success` failed twice, not charged | one state (T-3) |
| 6a | Payment needs confirming | Nuxt | `/success` held (B-1, 3DS) | the browser that made the sign-up (with the button), any other session (no button) |
| 6b | Card declined | Nuxt | `/success` declined (B-1) | one state |
| 7 | Welcome | Nuxt | `/success` complete | complete |
| 8 | Organizer guide | Drupal, community site | `/guide` | page |
| 9 | Site terms and consent | Drupal, community site | `/terms`, register form | page, consent line (unticked, error) |
| 10 | Report a problem | Drupal, community site | `/node/{nid}/report-problem` | form, error, thank-you |
| 11 | Takedown confirmation | Drupal, community site | `/node/{nid}/takedown` | confirmation, done |
| 12 | Mails | Nuxt-sent | not a page | invite link, stopped (not charged), card declined, confirm your payment, update card (renewal), confirm card (renewal), room is available; plus the organizer welcome and the report notification |

## Components this delta adds

Everything below is built from components `22-UI-SPEC.md` already lists (Nuxt UI 4.5.1 component inventory; socialbase inventory). Nothing is a new package.

| Component | Built from | Used by | Anatomy and rules |
|-----------|-----------|---------|-------------------|
| **Honeypot field** | a plain `input` in a wrapper | Invite entry, Report form | Hidden from sighted people by placing it off-screen, and from assistive technology with `aria-hidden="true"`, `tabindex="-1"`, `autocomplete="off"`. Never a visible label, never a puzzle. A filled honeypot gets the normal "sent" reply, so a bot learns nothing |
| **Resend with wait** | UButton `variant="link"`, text, polite live region | Invite entry (sent) | Shows the plain sentence "You can send it again in a minute." for 60 seconds, with no ticking numbers. Then the sentence is replaced by the link button "Send it again" and the polite region says "You can send the link again." once. Not a disabled button |
| **Editable list** | UFormField + UInput rows + UButton | Page types | One row per item: a visible label ("Page type 1"), the input, and an icon-only remove button (`i-lucide-x`) named "Remove ‹type›". After a row is removed, focus moves to the previous row's input, or to the "New page type" field when none is left. A last row "New page type" with a default button "Add a type" adds one; Enter in that field adds it. Maximum 8 rows; at 8, the add row is replaced by "You can have up to 8 page types." |
| **Secret field** | UInput `type="password"` | AI key | `autocomplete="off"`, paste allowed, no show-back, no "last four" hint. After a successful check the field is replaced by the "Key checked" success badge and a link button "Replace key". The value is never rendered into the page again |
| **Reason sentence** | UAlert body text | Failure | One plain sentence per failure code (table "Reason codes", below). The code itself is never shown, logged to the page, or put in a link |
| **Report reasons** | URadioGroup (Nuxt) or radios (Drupal Form API) | Report form | Four radios with legend "What's the problem?", no default selected |
| **Neutral alert** | UAlert, white surface, 4px left rule in `--ln-color-border-control`, an icon and words | Full server | The "info" look for a state that is neither an error nor a success. It uses existing Part 1 tokens only |

## Copywriting Contract

Conventions in the tables below: **Title** is the browser `<title>` and the h1 (Title Case, Part 6). Everything else is sentence case. `‹…›` marks a value filled in at run time. "Source" says where the string came from, so the Phase 23 UI plans can check it.

### 1. Invite entry (`/invite`)

| Element | Copy | Source |
|---------|------|--------|
| Title and h1 | Use Your Invite | New |
| Intro | Enter the email your invite went to. We'll send you a link to start setting up your community's site. | Research UI-SPEC table (first sentence); second sentence new |
| Field label | Email | Plan 23-01 |
| Field help | (none: the intro says which address) | New |
| Primary button | Send my sign-in link | Plan 23-01 |
| Primary button while sending | Sending… (spinner and text; the button is disabled while its own request is in flight) | Part 3 |
| Sent heading (h2, gets focus) | Check your email | New |
| Sent reply, the same for every address (T-23-02) | If this address is invited, we've sent a sign-in link. It works once, for 15 minutes. | Plan 23-01 |
| While the wait runs | You can send it again in a minute. | New (replaces a ticking countdown) |
| After the wait | Send it again (link button) | Plan 23-01 |
| Announced once when the wait ends | You can send the link again. | New |
| Invalid address (error formula) | This isn't an email address. Check it has an @ and a domain, like name@example.org. | New, Part 6 error formula |
| Error summary heading | Fix these to continue | Part 3 |
| Too many tries (we know why, and it says nothing about the list) | Too many tries from this connection. Wait a few minutes, then try again. | New |
| Server error (we don't know why) | Something went wrong on our side. Try again in a minute. | Part 3 |
| Help link under the form | How we handle your details (goes to `/#privacy`) | New; the target section carries the sentence in "Privacy sentence" below |

The sent reply is identical whether or not the address is on the list, whether or not a mail was sent, and whether or not the honeypot was filled. The page never shows an address back (T-23-02).

### UI Considerations: Invite entry

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Empty | h1, intro, the "Email" field, "Send my sign-in link" enabled | Focus starts at the top of the page. No placeholder carries meaning; the field has `type="email"`, `autocomplete="email"`, `inputmode="email"`. Paste works. |
| Filled | The address typed in the field | No validation while typing. The button stays enabled. |
| Sending | Button label "Sending…" with a spinner, disabled | Only this button is disabled, only while its request runs. The field keeps its value. |
| Error: address | Error summary "Fix these to continue" with a link to the field; the field shows the message under its label, `aria-invalid="true"`, `aria-describedby` set | On submit, not while typing. Focus moves to the error summary. |
| Error: too many tries | `role="alert"` alert with the "Too many tries" copy above the form | Shown once; the form stays usable. Says nothing about whether the address is invited. |
| Sent | An h2 "Check your email" and the sent reply in a success-styled panel replace the button; the field stays visible and filled | After the submit, focus moves to the new result heading (Part 3 focus rules), and the polite region repeats the sent reply once. The honeypot is never part of the announcement. |
| Sent, wait over | The "Send it again" link button | Pressing it repeats the request and restarts the 60 second wait. |
| Loading (page) | Not applicable: the page has no data to wait for | |

Accessibility checklist: see the "Accessibility checklist" section (row 1).

### 2. Link landing (`/invite/verify`)

The link in the mail opens this page. The page never uses the link up by itself (mail scanners open links first); only the button does.

| Element | Copy | Source |
|---------|------|--------|
| Title and h1 | Your Invite Link | New |
| Intro (ready) | Your link is ready. Continue to start setting up your community's site. | New |
| Primary button | Continue to sign-up | Plan 23-01 |
| Primary button while working | Checking… (spinner and text, disabled while the request runs) | Part 3 |
| Expired, used or not valid (one message for all three, so it reveals nothing) | This link has expired or was already used. Ask for a new one. | Plan 23-01, research Q1 |
| Link under that message | Get a new sign-in link (goes to `/invite`) | New |
| Server error | Something went wrong on our side. Try again in a minute. | Part 3 |
| After a good click | (no screen: the person goes straight to `/onboarding`; the polite region says "Taking you to sign-up.") | New |

### UI Considerations: Link landing

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Ready | h1, intro, one primary "Continue to sign-up" | The link's token is read from the address and posted only when the button is pressed. Nothing is consumed on page load. |
| Working | Button reads "Checking…" with a spinner | Disabled only while its own request runs. |
| Expired or used | Danger alert with the message, and the "Get a new sign-in link" link; no button | Focus lands on the alert, which carries no `role="alert"`: the focus move reads it once (F8, orchestrator 2026-11-08, built in 23-39). The message is identical for a forged, reused and expired link. |
| Server error | Danger alert "Something went wrong on our side. Try again in a minute." and the button stays | The link is not consumed by a server error. |
| Empty / loading | Not applicable: the page has no data to wait for | |

### 3. Sign-up (`/onboarding`)

The page keeps today's two fields and adds a description with page types, the AI choice, and the code. The email is no longer typed: checkout uses the address the invite went to (D-02).

| Element | Copy | Source |
|---------|------|--------|
| Browser title | Name Your Community - LocalNodes | Existing title shape ("‹Page Title› - LocalNodes") |
| h1 | Name Your Community | Existing h1, now Title Case |
| Intro | Pick a name and an address for your community's site. You can change the name later. | Replaces "Choose a name for your knowledge garden. This will become your unique subdomain." |
| Field label | Community name (was "Community Name") | Recased to sentence case: labels are not page titles |
| Address preview | ‹address›.localnodes.xyz, then a status word: "Checking…", "Available", "Taken. Try a different name.", "Couldn't check this right now. Try again in a moment." | Existing statuses reworded to the error formula |
| Field label | Email (was "Email Address") | Recased |
| Email field (read-only) | Shows the invited address. Help: "Your invite was sent to this address. We'll use it for checkout, and we'll send your sign-in link here once your site is ready." | New (D-02, D-13) |
| h2 | Page types for your library | New |
| Section intro | Page types sort the pages in your library, like "Meeting notes" or "How-to". Skip this and you'll start with the standard ones. | New (D-20) |
| Description label | Describe your community (optional) | New |
| Description help | A sentence or two is enough. We use it to suggest page types. | New |
| Suggest button (default style) | Suggest page types | New (plan 23-01) |
| Suggest button while working | Suggesting… | Part 3 |
| Suggested (announced once) | 5 page types suggested. You can edit them. | New |
| Row label | Page type 1, Page type 2 … | New |
| Remove button (icon only) | accessible name: Remove ‹type› | Part 4 icon rule, plan 23-01 |
| Add row label and button | New page type, then the default button "Add a type" | Plan 23-01 |
| At 8 rows | You can add up to 8 extra page types; five standard types are already included. | Plain-words pass (the limit counts the extra types, not the five standard ones) |
| Always-included line | Always included: Blog, Content, Dialog, News and Reference. | New (D-20) |
| Fallback (neutral alert) | We couldn't suggest types just now. You can add your own, or skip this. | Plan 23-01 |
| Too many suggestions asked for | You've asked for suggestions a lot. Wait a bit, or add your own types. | New |
| Description too short or too long | Write at least 10 characters so we can make useful suggestions. / Keep it to 400 characters or fewer. | New |
| Group legend | Which AI should your site use? | New (D-21) |
| Group help | This sets up your site's AI assistant and search. | New |
| Option 1 (selected by default) | Use the included AI service. Description: "No setup. We cover the cost, with a limit per site." | New (D-19); label reworded in the plain-words pass |
| Option 2 | Your own Gemini account. Description: "Use a key from your own Google Cloud project." | New; label reworded in the plain-words pass |
| Option 3 | Your own OpenRouter account. Description: "Use a key from your own OpenRouter account." | New; label reworded in the plain-words pass. Shown only while the OpenRouter choice is switched on for the site (off for now) |
| OpenRouter recall line | This option may miss some members-only pages when answering. Use the included service if you need those pages. | Reworded in the plain-words pass (orchestrator, rule C, 2026-11-08; shown under Option 3 until todo `2026-11-08-openrouter-member-recall` closes, then removed) |
| Key field label | Gemini key / OpenRouter key | New |
| Key field help | An API key is the private code from your AI service that lets this site use it. Paste your key. We check it once, then keep it only until your site is set up. We never show it again. | New (D-21); first sentence added in the plain-words pass. The field label stays "Gemini key" / "OpenRouter key" |
| Check button (default style) | Check key | Plan 23-01 |
| Check button while working | Checking… | Part 3 |
| Key checked | Key checked (success badge), with the link button "Replace key" | Plan 23-01 |
| Key failed | That key didn't work. Check you copied all of it, then try again. | New |
| Too many key checks | Too many checks. Wait a few minutes, then try again. | New |
| Key not checked at submit | Check your key before continuing. | New |
| Gemini checkbox (required) | This key is from a Google Cloud project with billing turned on | Plan 23-01 |
| Gemini checkbox not ticked | Confirm the key's project has billing turned on. | New |
| OpenRouter line | In OpenRouter's privacy settings, turn on Zero Data Retention before continuing, so the companies that run the AI don't keep your community's text. | New (D-21); reworded in the plain-words pass |
| Coupon link button | I have a code | Plan 23-01, Part 7 |
| Coupon field label and button | Code, then the default button "Apply code" | New |
| Coupon pre-filled from a pilot invite | The field shows the code. Help: "Your invite includes this code." The page already reads as a pilot (the price line and the lines under the button below) before anyone presses "Apply code": the server says what the invite's code offers when the price is read. | Plan 23-01; the pilot reading is the plain-words pass |
| Coupon accepted, a free pilot | Your pilot code gives you ‹three months› free; paying afterwards is your choice. ("1 month" or "6 months" when the code gives that; "three" is the only month count written as a word.) | Plain-words pass; replaces the subscription sentence |
| Coupon accepted, a discount | Code applied. Your discount starts with your site's first bill. | Plain-words pass; replaces the subscription sentence |
| Code could not be checked (a payment-service outage or lost connection; also a good reply that carries no offer) | We couldn't check that code just now. Please try again. | Plain-words pass. Words on screen stay neutral until a check works |
| Coupon already used | This code has already been used. Ask whoever gave it to you for a new one. | Part 7 |
| Coupon expired | This code has expired. Ask whoever gave it to you for a new one. | New |
| Coupon not recognised | We don't recognise that code. Check it and try again. | New |
| Primary button | Continue to card details | T-3, signed off by the orchestrator (C, 2026-11-08) |
| Primary button while working | Redirecting to card details… | T-3 (C) |
| Price line, above the button (paid, and until a code has been checked) | ‹price› a ‹interval›, for example "$20 a month". Read from the Stripe price on the server. | T-3 (pane addition: a setup-mode checkout page shows no price, so the form must) |
| Price line, above the button (the code in the field is a free pilot) | Free for ‹three months›, then ‹price line› only if you choose to continue. | Plain-words pass. In page order the price line comes after the code field |
| Under the button (paid, or no code) | We'll save your card now and charge it only once your site is live. | T-3 (C) |
| Under the button (the code in the field is a free pilot) | Two lines. We save your card now; your ‹three›-month pilot costs nothing, and we charge it only if you choose to keep the site. / We keep it so you won't need to enter it again if you choose to continue. | Plain-words pass |
| Under the button (a code the server has not classified, or whose check failed) | We'll save your card now. What you pay, if anything, depends on your code; we'll show it before you continue. | Plain-words pass: neutral words that promise nothing |
| Pressing "Continue to card details" with a code (invited sign-ups) | The code is checked first. If what it offers changes the words on screen, the new words show and a second press continues. A code the server turns down, or a check that could not be made, shows its message and stays on the page. | Plain-words pass. Public sign-ups ignore codes at checkout, so they always read as paid |
| Checkout could not start (inline alert, replaces the toast) | We couldn't start checkout. Try again in a moment. | New, Part 5 (a toast is never the only place) |
| Error summary heading | Fix these to continue | Part 3 |
| Community name empty | Enter a name for your community. | New |
| Paid sign-ups not open yet (the refusal when a sign-up that is not 100% off meets NUXT_PAID_SIGNUPS_ENABLED off; 23-32) | We're not taking paid sign-ups yet. If you have a code, enter it above. | Orchestrator, 2026-11-08 afternoon, answer 1 (the gate itself) |

**Full server (a state of this page).** When there is no room for another site, the form is replaced by this, and checkout is not offered (D-08).

| Element | Copy | Source |
|---------|------|--------|
| h1 | Waiting for Room | New |
| Neutral alert | We are full right now; you have not been charged. | Plain-words pass; replaces the two lines "We're full right now. We'll email you when there's room." and "You haven't been charged." The page promises no email |

### UI Considerations: Sign-up

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Start (empty) | Name field, address preview empty, the invited email read-only, the page-types section collapsed to its description field, AI choice on "Use the included AI service", "I have a code" link button | Focus starts at the top. Name field is first in the tab order. The email is `readonly`, not `disabled`, so it is read out and can be selected. |
| Address check | Status word beside the address, announced as "Available" or "Taken" through the polite region | Never colour alone: icon plus word (Part 5). |
| Page types: suggesting | Button "Suggesting…" with spinner; the list area has `aria-busy="true"` | Polite: "Suggesting page types." The rest of the form stays usable. |
| Page types: suggested | Rows 1 to 5, each with a visible label, input and remove button; the add row; the always-included line | Polite: "5 page types suggested. You can edit them." Focus moves to the first row's input. |
| Page types: removed a row | The row disappears; focus moves to the previous row's input (or the add row's input if none is left) | Polite: "‹type› removed." |
| Page types: fallback or rate limited | Neutral alert or danger alert with the copy above; the add row stays | The person can add their own types or skip. Nothing blocks checkout. |
| AI choice: default | Option 1 selected; no extra fields | |
| AI choice: own Gemini key | Key field, "Check key", the billing checkbox | Key and checkbox are both required. |
| AI choice: own OpenRouter key | Key field, "Check key", the Zero Data Retention line | |
| Key: checking | "Checking…" with a spinner; the field keeps focus | The key is never put back into the page, a log or the address bar. |
| Key: checked | "Key checked" success badge and "Replace key" | The field is gone; only the badge shows. Polite: "Key checked." |
| Key: failed | Field error under the label, `aria-invalid="true"` | |
| Coupon: collapsed / open | Link button with `aria-expanded`; opening moves focus to the "Code" field | |
| Coupon: accepted / rejected | Success line (pilot or discount words), or the field error with the message above | The three rejection messages replace each other; none reveals which other codes exist. Editing the field clears the success line and drops any check still on its way, so a late reply never words the page for a code that is no longer in the field. |
| Submitting | Button "Redirecting to card details…" with a spinner, disabled | Only while the request runs. |
| Error summary | "Fix these to continue", with one link per failing field | On submit only. Focus moves to the summary. Each message is also under its field. |
| Checkout could not start | Danger alert above the form, `role="alert"` once | The form keeps its values. |
| Full server | h1 "Waiting for Room", the neutral alert, no form, no payment button | The alert is `role="status"`. The page offers no way to pay. The page no longer promises an email; the invited address is still saved to the waiting list on the capacity read for an invited session, so a "There's room" mail can go out later (behaviour unchanged). |
| Loading (page) | The server decides "full" before the page renders, so there is no flash of the form | |

### 4. Progress (`/success`, waiting)

| Element | Copy | Source |
|---------|------|--------|
| Browser title | Setting Up Your Site - LocalNodes | Replaces "Setting Up Your Garden - LocalNodes" |
| h1 | Setting Up Your Site | Replaces "Growing your garden..." |
| Intro | This usually takes a few minutes. We'll email you when it's ready. | Plain-words pass; promises no number of minutes. No time line, no countdown |
| Steps | Card saved · Setting up your server · Installing your site · ‹payment step› · Your site is ready. The payment step reads "Confirming your free pilot" for a free pilot, "Taking your first payment" for a paid sign-up, and "Confirming your card" until the first status reply says which it is (or when it cannot be read). The status reply carries a `pilot` flag for this. | Existing step names, "garden" replaced; "Taking your first payment" added by the B-1 delta (23-ORCH-OUTBOX.md "revised plan delta for Tom's billing rules"), approved as written under rule C (23-RULINGS-1108.md, 2026-11-08 afternoon). It is the active step while the first payment is taken and the site is handed over (status ready, 23-32) |
| Under the steps | We'll email your sign-in link when your site is ready. | D-13; replaces "You'll receive a welcome email when everything is ready." |
| Polite announcement | The step name only, when it changes: "Setting up your server." | Part 3 |

### UI Considerations: Progress

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Waiting | h1, intro, the step list (done steps keep normal text with a check icon, the active step is 600 weight with a spinner, waiting steps are muted), the under-steps line | One polite region announces step changes only, never percentages. No strikethrough. The existing decorative animation stays hidden from assistive technology and stops under reduced motion. |
| Empty (no session) | h1 "Nothing to Show Here", body "There's nothing to show yet. Open the sign-in link from your email to set up your community's site.", then the "Back to the home page" link (orchestrator, rule C, 2026-11-08) | The link names where it goes. |
| Loading (first poll) | The step list with the first step active | |
| Error (status can't be read) | Neutral alert "Couldn't check your site's progress right now. We'll keep trying, and we'll email you." | Polling continues; the person is not blocked. |
| Success | Moves to the welcome screen (7) | Focus moves to the new h1. |

### 5. Failure and retry (`/success`, failed)

| Element | Copy | Source |
|---------|------|--------|
| h1 | Setting Up Your Site | Same h1 as progress |
| Alert, first line | Setting up your site didn't finish. You haven't been charged. | T-3 (C) |
| Alert, one sentence | The sentence for the reason, from "Reason codes" below | Plan 23-01 |
| Line under the alert | Try setting up your site once more. If it still doesn't work, we'll stop. You won't be charged. | T-3 (C), reworded in the plain-words pass |
| Primary button | Retry site setup | Part 7 |
| While retrying | Retrying… (spinner and text); then the progress screen with the same intro as a first try ("This usually takes a few minutes. We'll email you when it's ready.") | Part 3; plain-words pass |
| Retry request failed | We couldn't start the retry. Try again in a moment. | New |
| Line under the alert (failed, no retry offered, not yet stopped) | We're finishing up and will email you about what happens next. | Orchestrator, rule C, 2026-11-08, conditional on 23-38; on attempt 2 only (orchestrator ruling point 1 (c), 2026-11-08) |

### UI Considerations: Failure and retry

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Failed, retry available | Danger alert (icon, words, the reason sentence), the line under it, one primary "Retry site setup" | Focus moves to the alert when the failure first appears. The alert carries no `role="alert"`, so the focus move reads it once (F8, orchestrator 2026-11-08, built in 23-39). No reason code, link or key ever shows (T-23-01). |
| Retrying | The button reads "Retrying…" with a spinner and is disabled | Polite: "Retrying site setup." |
| Retry request failed | Second danger alert above the button | The button comes back. |
| Reason unknown | The alert body is "Something went wrong on our side." | Same layout. |
| Failed, no retry offered, not yet stopped | Danger alert (first line and the reason sentence), then the line "We're finishing up and will email you about what happens next." No retry line and no button. On attempt 1, the danger alert only. | A site's own failure inside its 10-minute window, or a stop still running (23-14); the page keeps polling. Shown only while canRetry and stopped are both false and the status reply's attempt is 2 (orchestrator, rule C, 2026-11-08, conditional on 23-38: true because the 23-38 sweep runs the stop when no one reads the status; attempt 2 only per ruling point 1 (c), 2026-11-08, because on attempt 1 the window ends in the free retry and no mail goes out). |
| Empty | Not applicable | |
| Success | The retry works: the progress screen, then the welcome screen | |

### 6. Stopped (`/success`, failed twice; T-3 replaces "Refunded")

| Element | Copy | Source |
|---------|------|--------|
| h1 | We Couldn't Set Up Your Site | New |
| Alert | We couldn't set up your site. You weren't charged, and we've removed your saved card. | T-3 (C, with the orchestrator's amendment "your saved card") |
| Line under the alert | We've emailed you the details. | New |
| Link | Back to the LocalNodes home page | New |

### UI Considerations: Stopped

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Stopped | Danger-styled alert with the sentence above, no retry button | The stop (hold, lock and capacity released, card detached) has happened before this shows; the screen reads it from the server, so a reload shows the same thing. |
| Empty / loading / error | Not applicable: the state comes from the same status read as the failure screen | |
| Success | Not applicable: this is the end of the flow | |

### 6a. Payment needs confirming (`/success`, held; B-1, 3DS)

| Element | Copy | Source |
|---------|------|--------|
| Browser title and h1 | Confirm Your Payment | B-1 delta (23-ORCH-OUTBOX.md "revised plan delta for Tom's billing rules"), approved as written under rule C (23-RULINGS-1108.md, 2026-11-08 afternoon) |
| Body | Your bank needs you to confirm the first payment. We've emailed you a link. Your site is ready and waits for you until ‹time and date, 24 hours on›. | B-1 delta (23-ORCH-OUTBOX.md "revised plan delta for Tom's billing rules"), approved as written under rule C (23-RULINGS-1108.md, 2026-11-08 afternoon) (see the build note on the time slot below) |
| Primary button (the browser that made this sign-up only) | Confirm my payment | Tom's answer 3 (23-RULINGS-1108.md, 2026-11-08 afternoon): the same label as the 3DS mail's button |

**Owner-only button rule (Tom's answer 3, 2026-11-08).** The "Confirm my payment" button shows only to the browser that made this sign-up, bound to that sign-up's session: the invited session (`ln_invite`) that started the checkout. Any other session sees the h1 and the body only, the email-only text. The hosted invoice URL never appears in the HTML of any session; the button posts to the sign-up site, which redirects only the owner to Stripe's page (23-37). The 3DS mail keeps its own button. Tests cover both the owner and another session.

**Build note on the time slot (not copy).** Stripe voids an unpaid first invoice 23 hours after the subscription is created, so the hold ends there (23-32): the slot shows that moment, the same value as in the 3DS mail. The format is open question Q-time below; until it is answered, both read "November 9, 2026 at 4:15 PM UTC".

### UI Considerations: Payment needs confirming

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Held, the browser that made the sign-up | h1, the body in a neutral alert, the primary "Confirm my payment" button | Focus moves to the h1 when the screen appears. The button is a form POST, so it works with scripts off; it opens Stripe's payment page. The page keeps polling, and moves to the welcome screen once the payment is confirmed. |
| Held, any other session | h1 and the body only | No button, no link to the payment page anywhere in the page. |
| Hold ended without a confirmation | Open question Q-held-expiry below; until it is answered, the card-declined screen (6b) | The site is removed and nothing is charged (B-1). |
| Empty / loading / error | Not applicable: the state comes from the same status read as the progress screen | |

### 6b. Card declined (`/success`, declined; B-1)

| Element | Copy | Source |
|---------|------|--------|
| Browser title and h1 | Your Card Was Declined | B-1 delta (23-ORCH-OUTBOX.md "revised plan delta for Tom's billing rules"), approved as written under rule C (23-RULINGS-1108.md, 2026-11-08 afternoon) |
| Alert | Your card was declined, so we didn't finish setting up your site. You weren't charged. | Tom's words (23-RULINGS-1108.md "Billing rules", B-1), approved under rule C |
| Primary button | Try again (goes to `/invite`) | B-1 delta (23-ORCH-OUTBOX.md "revised plan delta for Tom's billing rules"), approved as written under rule C (23-RULINGS-1108.md, 2026-11-08 afternoon) |

### UI Considerations: Card declined

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Declined | h1, the danger alert with the sentence above, one primary "Try again" | Focus moves to the h1. The alert carries no `role="alert"` (F8). There is no free retry for a declined card (D-15 note); "Try again" starts over from a new sign-in link, because the invite has been reopened. The page stops polling. |
| Empty / loading / error | Not applicable | |

### 7. Welcome (`/success`, complete)

| Element | Copy | Source |
|---------|------|--------|
| Browser title and h1 | Your Community's Site Is Ready | Source copy (Part 7): "Your community's site is ready", cased as a title per Part 6 |
| Site address line | Your site: ‹address›.localnodes.xyz | New |
| Sign-in line | Check your email for your sign-in link. | D-13 (plan wording: "Check your email for your sign-in link") |
| Primary button | Open your site (with the external-link icon and the hidden words "(opens another site)") | Part 7 |
| h2 | Your first three steps | New |
| Step 1 | Set your password. | Guide step 1 |
| Step 2 | Open your group. | Guide step 2 |
| Step 3 | Upload your first files. | Guide step 3 |
| Link | Read the organizer guide (goes to ‹address›.localnodes.xyz/guide; external icon, same tab) | New |

### UI Considerations: Welcome

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Complete | h1, the address, the sign-in line, one primary "Open your site", the three steps, the guide link | The page never shows a sign-in link, a password button or a key (T-23-01). Focus moves to the h1 when the screen replaces progress. |
| Complete, no site address received | Same screen without the address line and with "Back to the LocalNodes home page" instead of "Open your site" | Existing fallback, reworded. |
| Empty / loading / error | Not applicable: reached only from the progress screen | |

### 7a. Error page (any page that fails to open)

| Element | Copy | Source |
|---------|------|--------|
| Browser title and h1, a missing page (404) | Page Not Found | Plain-words pass |
| Body, a missing page | We couldn't find this page. | Plain-words pass |
| Browser title and h1, any other error | Something Went Wrong | Plain-words pass |
| Body, any other error | We couldn't open this page. Try again, or return to LocalNodes. | Plain-words pass |
| Link | Back to the LocalNodes home page | Plain-words pass |

The page never shows the status code or the server's message (they can name internals). While developing, the code goes to the browser console only.

### 7b. Keep your site (`/pilot/continue`, the free pilot's end)

Opening the page changes nothing (mail scanners open links first); only the button's press records the yes. The yes works only before the free end.

| Element | Copy | Source |
|---------|------|--------|
| h1 | Keep your LocalNodes site | Existing |
| Line 1 | Your free pilot ends on ‹date›. If you do nothing, we won't charge you anything. | Existing |
| Line 2 (a price is known) | Continuing costs ‹price› for one community site, including all its groups and members, after your free period and only if you choose it. We charge the card you saved when you signed up. To continue, choose "Keep my site" before ‹date›. | Plain-words pass |
| Line 2 (the price could not be read) | We cannot confirm the continuation price right now; please try again before choosing to continue. No "Keep my site" button, and the page offers "Try again". | Plain-words pass |
| Button | Keep my site | Existing |
| Done (a price is known) | Done. Your site stays open. It costs ‹price›, charged to the card you saved, starting with the first bill after your free months. Questions? Write to hello@localnodes.xyz. | Plain-words pass: no date, because the first charge is the first renewal after the free months |
| Done (no price) | Done. Your site stays open. Questions? Write to hello@localnodes.xyz. | Plain-words pass |

### 8. Organizer guide (Drupal, `/guide`)

Reading width 72ch (Typography). Every step is an h2 inside a numbered list. Step names match the welcome screen's three steps word for word.

| Element | Copy | Source |
|---------|------|--------|
| Browser title and h1 | Organizer Guide | New |
| Intro | This guide takes you from your sign-in link to your first answer with sources. | Part 7 ("from 'You're signed in' to 'You got your first cited answer'") |
| Step 1 (h2) | Set your password | Matches welcome step 1 |
| Step 1 body | Open the sign-in link in your welcome email. It brings you to your site and asks you to choose a password. Choose one and save it. You're signed in. | New |
| Step 2 (h2) | Open your group | Matches welcome step 2 |
| Step 2 body | Your community already has one group, named after it. Open it from the menu. You can rename it, or make more groups, whenever you like. | New (research Open Question 7) |
| Step 3 (h2) | Upload your first files | Matches welcome step 3 |
| Step 3 body | In your group, open the Import tab and choose Upload files. Choose your files, tick the box that says you have the right to share them, and press the Import button. | New |
| Step 4 (h2) | Wait for search to catch up | New |
| Step 4 body | The Search status panel on the Import tab shows how many of your pages are searchable, for example "18 of 21". Search catches up in the background, usually within a few minutes. You can leave the page. | New |
| Step 5 (h2) | Ask the AI assistant a question | New |
| Step 5 body | Open the AI assistant and ask something your files answer. The answer shows numbered sources. Open one to check it. When you see Sources under an answer, you got your first cited answer. | New |
| Section (h2) | Your group's fund | T-4 (Tom, TA-1). Shown only when the site has `localnodes_web3` on |
| Fund body | Each group can have a fund: money the group holds together. A group organizer sets it up from the group's Fund tab. Money leaves the fund only when members vote for it and enough of them agree. Open the Fund tab to set it up. | T-4 |
| Section (h2) | Network fees | T-4. Shown only when the site has `localnodes_web3` on |
| Fees body | Some actions in a fund, such as a vote, have a small network fee. Your community pays these fees, so members never do. As an organizer, you can see how much of this month's limit is used. | T-4. The last sentence and its link ship only if the monthly limit page exists at build time (it may be Phase 25's) |
| Section (h2) | Using the assistant | T-4. Always shown |
| Assistant body | Ask the assistant about anything in your community's files and posts, for example "When is the next meeting?" or "What did we decide about the budget?". Every answer lists its sources, so you can check it. It only sees what you're allowed to see: two people asking the same question can get different answers. It can't change anything on the site yet, and it can't see your email or other websites. | T-4 |
| Help line | Stuck? Use Get help in the footer. | Part 5 consistent help |

The three sections come after the five numbered steps, as h2 sections outside the numbered list. Member-facing lines use no crypto words (T-4): no "wallet", "token", "gas", "chain" or "crypto".

### UI Considerations: Guide

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Page | h1, intro, five numbered steps with h2 each, then "Your group's fund" and "Network fees" (only with `localnodes_web3` on) and "Using the assistant", then the help line | Static. 72ch. Link text names where it goes ("Open the Import tab"), never "here". |
| Empty / loading / error / success | Not applicable: a static page with no data | |
| Access | Signed-in people with `access content` (23-13's threat model T-23-42; pane correction 2026-11-08, stricter than the first draft); a menu link shows for site managers | |

### 9. Site terms and consent (Drupal, `/terms` and the register form)

The text is a draft that a lawyer reviews before the first real pilot (D-25). The canvas shows the draft so Tom can check tone and length; it is not final legal text.

| Element | Copy | Source |
|---------|------|--------|
| Browser title and h1 | Site Terms | New |
| Intro | These are the rules for using ‹community name›'s site. They apply to everyone with an account. | New |
| h2 | Who runs this site | New |
| Body | ‹Community name› is run by its organizers. LocalNodes hosts the site. | New |
| h2 | What you can share | New |
| Body | Share only what you have the right to share: your own words, openly licensed work, or work you have permission to use. When you import files or web pages, you confirm you have that right. | Matches the Part 4 rights confirmation |
| h2 | Taking content down | New |
| Body | If someone tells us a page shouldn't be here, the organizers or the host can unpublish it. Use "Report a problem with this page" on any imported page. | D-25 |
| h2 | The AI assistant | New |
| Body | The AI assistant and the AI overview write answers from pages on this site. They can be wrong. Check the sources they show. | Part 6 AI disclosure |
| h2 | Your personal data | Orchestrator, rule C, 2026-11-08 (23-26 answer (b)) |
| Body, bullet 1 | What this site keeps: your account (name, email and password), what you post and upload, and, if you connect one, your wallet's public address. | Same |
| Body, bullet 2 | Who can see it: organizers and site managers can see your account details. Your posts follow each group's visibility settings. Other members can't see your email unless you choose to show it on your profile. | Orchestrator, 2026-11-08 (bullet 2 ruling: the site sets social_profile_show_email false at install) |
| Body, bullet 3 | The AI assistant: when you ask it something, your question and the pages it uses are sent to this community's AI provider to write the answer. They aren't used to train AI models. | Same |
| Body, bullet 4 | Leaving: you can delete your account from your account settings (Cancel account), or ask the site's organizers or hello@localnodes.xyz to remove your data. | Same; the help address is T-1 |
| h2 | Changes | New |
| Body | If these terms change, we'll ask you to agree to the new version. | New |
| Register-form checkbox label | I agree to the site terms (the words "site terms" are the link) | New |
| Not ticked on submit | Agree to the site terms to create your account. | New |
| Version line | Draft for review, ‹date› (D-30 US format, e.g. "Draft for review, November 8, 2026"), at the end of the page under the sections. The date is generated from when the terms text last changed, never hard-coded. | Orchestrator, rule C, 2026-11-08 |
| Footer link | Site terms (links to /terms), after "Open source", separated by the same middot: ‹name› · a community on LocalNodes · Open source · Site terms | Orchestrator, rule C, 2026-11-08 |

### UI Considerations: Terms and consent

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Terms page | h1, intro, six h2 sections at 72ch, then the version line | Static. The same text works whether it is a policy page or a basic page. |
| Consent: unticked | The checkbox above the primary button, never pre-ticked | Part 4 rule for rights confirmations applies by analogy. |
| Consent: error | Error summary link to the checkbox and the message under it | On submit only. |
| Empty / loading / success | Not applicable beyond the above | |

### 10. Report a problem (Drupal, `/node/{nid}/report-problem`)

Open to anyone, signed in or not. No CAPTCHA. Paste works.

| Element | Copy | Source |
|---------|------|--------|
| Link on the Source box of an imported page | Report a problem with this page | Plan 23-01, D-25 |
| Browser title and h1 | Report a Problem with This Page | New (Title Case, Part 6) |
| Intro | Tell us what's wrong with ‹page title›. Your report goes to this site's organizers and to the host of the site. | New |
| Legend | What's the problem? | New |
| Radio 1 | I own this and didn't agree to it being shared | Research Q11 |
| Radio 2 | It shares someone's personal information | Research Q11 |
| Radio 3 | It's wrong or harmful | Research Q11 |
| Radio 4 | Something else | Research Q11 |
| Details label | Details (optional) | New |
| Details help | Say what's wrong and, if you can, where on the page. Up to 2,000 characters. | New |
| Email label | Your email (optional) | New |
| Email help | Add it if you'd like a reply. The organizers and the host will see it. | New |
| Primary button | Send report | Plan 23-01 |
| No radio chosen | Choose what the problem is. | New |
| Details too long | Shorten the details to 2,000 characters or fewer. | New |
| Bad email | This isn't an email address. Check it has an @ and a domain, like name@example.org. | Same as the invite page |
| Too many reports | Too many reports from this connection. Wait a while, then try again. | New |
| Thank-you h1 | Report Sent | New |
| Thank-you alert | Thanks. We've sent your report to this site's organizers and to the host. | New |
| Thank-you line | They can unpublish the page if it shouldn't be here. | New |
| Thank-you link | Back to ‹page title› | Part 6 link rule |

### UI Considerations: Report a problem

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Empty | h1, intro, four radios with none chosen, the two optional fields, "Send report" | A hidden spam trap (the honeypot component) sits off-screen. Focus starts at the top. |
| Error | Error summary "Fix these to continue", messages under the fields | On submit. Focus to the summary. The radio group error sits under the legend. |
| Too many reports | Danger alert above the form | Five reports per hour per connection. |
| Sending | Button "Sending…" with a spinner, disabled | Only during the request. |
| Success | Thank-you state; focus moves to the h1 | The report's details are not shown back on the page. |
| Loading | Not applicable | |

### 11. Takedown confirmation (Drupal, `/node/{nid}/takedown`)

Uses the Part 3 confirmation pattern as its own page (the socialbase confirm form at `/node/{nid}/takedown`), not a modal (F10, orchestrator 2026-11-08: the spec follows what 23-05 built). Open to people who can edit the page, site managers and the group's organizers.

| Element | Copy | Source |
|---------|------|--------|
| Title (the question, with the page's own name) | Unpublish ‹page title›? | Part 3 |
| Body | This hides the page from everyone except people who can edit it. Nothing is deleted. You can publish it again from the page's edit form. | New |
| Safe button (default style, gets focus first) | Keep page published | Part 3 |
| Destructive button | Unpublish this page | Research Q11 |
| Done (success alert) | ‹page title› is unpublished. To publish it again, edit the page and turn Published back on. | New |

### UI Considerations: Takedown

| State | What the person sees | Behaviour and rules |
|-------|----------------------|---------------------|
| Confirmation | A page with the question as its title, the body, and the two buttons, safe button first | The safe button comes first in Tab order. "Keep page published" leaves the page unchanged and goes back without unpublishing. |
| Done | Success alert on the page | Logged with who did it and when (not shown). |
| Error | "Something went wrong on our side. The page is still published." | The sentence says whether anything changed (Part 3). |
| Empty / loading | Not applicable | |

### 12. Mails sent by the sign-up site

They use the LocalNodes mail look from 22.1-07 (white card, no images, a footer in 14px muted text that passes 4.5:1). Mails that go to the early-access list carry an unsubscribe link (LANDING.md standing rule); the stopped, card declined, confirm your payment and renewal card mails go to a customer and do not. Every mail the sign-up site sends has reply-to `hello@localnodes.xyz` (T-1).

| Mail | Subject | Body | Button and footer |
|------|---------|------|-------------------|
| Invite link | Your LocalNodes sign-in link | Here's your link to start setting up your community's site. It works once, for 15 minutes. If it stops working, ask for a new one at localnodes.xyz/invite. If you didn't ask for this, you can ignore this email. | Button "Open my sign-in link". Footer: "Sent by LocalNodes · Home base for communities that run things together." plus "Unsubscribe". |
| Stopped (T-3) | We couldn't set up your site | We couldn't set up your site. You weren't charged, and we've removed your saved card. | No button. Footer as above, no unsubscribe link. |
| Card declined (B-1, the first payment) | Your card was declined | Your card was declined, so we didn't finish setting up your site. You weren't charged. | Button "Try again" (goes to localnodes.xyz/invite). Footer as above, no unsubscribe link. Source: B-1 delta (23-ORCH-OUTBOX.md "revised plan delta for Tom's billing rules"), approved as written under rule C (23-RULINGS-1108.md, 2026-11-08 afternoon). |
| Confirm your payment (B-1, 3DS on the first payment) | Confirm your payment | Your community's site is ready. Your bank needs you to confirm the first payment before we hand it over. Please confirm it by ‹time, date›; after that we'll remove the site and you won't be charged. | Button "Confirm my payment" (the invoice's hosted page). The mail always has the button (Tom's answer 3). Footer as above, no unsubscribe link. Source: B-1 delta (23-ORCH-OUTBOX.md "revised plan delta for Tom's billing rules"), approved as written under rule C (23-RULINGS-1108.md, 2026-11-08 afternoon). The time is the end of the hold (23 hours after the subscription starts; see section 6a). |
| Update card (renewal; B-2 Phase 23 part, `invoice.payment_failed`) | Your card didn't go through | Your community's site is still open, but we couldn't charge your card. Please update your card by ‹date 7 days after the failed charge, e.g. November 15, 2026›. | Button "Update my card" (the invoice's hosted page). Footer as above, no unsubscribe link. Source: T-3 (C), with 7 days from Tom's billing rule B-2 (renewal mails are as in the earlier delta, with 7 days; approved 2026-11-08 afternoon). Renewals only: a failed first payment gets the card declined mail. |
| Confirm payment (renewal; B-2 Phase 23 part, `invoice.payment_action_required`) | Confirm your site payment | Your community's site is still open, but your bank needs you to confirm the payment. Please confirm it by ‹date 7 days after the charge, e.g. November 15, 2026›. | Button "Confirm my payment" (the invoice's hosted page). Footer as above, no unsubscribe link. Source: T-3 (C) with the payment_action_required amendment, and 7 days from B-2 as above. Renewals only. Plain-words pass: this mail has its own subject, and neither renewal mail states a consequence; the site is still open and the date is the day the card needs sorting by. |
| Free pilot ends (notice, with the continue link) | Your free LocalNodes pilot ends on ‹date› | Your free pilot ends on ‹date›. / After that, the site costs ‹price› only if you choose to keep it; we charge only if you say yes. To keep it, choose "Keep my site" below before ‹date›. | Button "Keep my site" (goes to `/pilot/continue`). After the button: "If you do nothing, we won't charge you anything. Your site stays open for 30 days after that so you can export what you need, and we'll write to you at least a week before we remove it." and "Questions? Reply to this email." Footer as above, no unsubscribe link. Plain-words pass. |
| Room is available | There's room for your community's site | There's room for your community's site now. Ask for a sign-in link to start at localnodes.xyz/invite. | Button "Open sign-up". Footer as above with "Unsubscribe". |

## Accessibility checklist

### Unsubscribe page (`/unsubscribe`, 23-19 follow-up; orchestrator, rule C, 2026-11-08)

| Element | Copy |
|---------|------|
| Browser title and h1 | Unsubscribe |
| Intro (never shows the address) | Stop getting LocalNodes early-access emails at this address. |
| Button | Unsubscribe |
| Button while working | Unsubscribing… |
| Done | You're unsubscribed. We won't send you early-access emails anymore. |
| Link doesn't work | This unsubscribe link doesn't work. Reply to any of our emails, or write to hello@localnodes.xyz, and we'll take you off the list. |
| Server problem | Something went wrong on our side. Try again in a minute. |

Rules:
- A GET of `/unsubscribe` never unsubscribes, because mail scanners prefetch links. Only the button's POST, or the RFC 8058 one-click POST, removes the address.
- Links never expire: an HMAC-signed address plus segment with no time limit. CAN-SPAM requires at least 30 days.
- The "link doesn't work" and "server problem" lines take focus when they appear and carry no `role="alert"`, so the focus move reads them once (F8, orchestrator 2026-11-08, built in 23-39).

Each Phase 23 screen is scanned by axe-core (`wcag2a`, `wcag2aa`, `wcag21a`, `wcag21aa`, `wcag22aa`) with zero serious or critical findings, in every state listed in the row, and gets a recorded keyboard-only and screen-reader pass (22-UI-SPEC Part 5). Paste is checked in every email, key, code and report field. 

| # | Screen | States axe scans | Keyboard path | Screen reader hears | Paste check |
|---|--------|------------------|---------------|---------------------|-------------|
| 1 | Invite entry | empty, filled, sending, error (address), error (too many tries), sent, sent with resend available | Tab: skip link, header, Email, Send my sign-in link, "How we handle your details", footer. After a failed submit, focus is on the error summary and its link goes to the field. In the sent state, "Send it again" comes after the field. | h1 "Use Your Invite". On error: the summary heading, then each message. On sent: the heading "Check your email", then the sent reply, once. When the wait ends: "You can send the link again." once. | Paste an address into Email and submit: accepted. The honeypot is not announced and not reachable by Tab. |
| 2 | Link landing | ready, working, expired or used, server error | Tab: skip link, header, Continue to sign-up, footer. On expired, focus lands on the alert, then the "Get a new sign-in link" link. | h1 "Your Invite Link". On expired: the message once, read by the focus move (no `role="alert"`, F8). | Not applicable: no field |
| 3 | Sign-up | start, address checking and available and taken, page types (suggesting, suggested, row removed, fallback, rate limited), AI choice (default, Gemini key, OpenRouter key, key checked, key failed), coupon (collapsed, open, accepted, rejected, pre-filled), error summary, submitting, checkout could not start | Tab order follows the page: skip link, header, Community name, Email (read-only, still reachable), Describe your community, Suggest page types, each row's input then its Remove button, New page type, Add a type, the AI choice group (arrow keys move inside the group), key field, Check key, billing checkbox, I have a code, Continue to card details. | Each field's label and help. The radio group's legend "Which AI should your site use?". The row remove buttons as "Remove ‹type›". Polite messages for address status, suggested count, row removed, key checked. The key is never read back. | Paste a description, a key and a code: all accepted. A key pasted from a password manager works. |
| 4 | Progress | waiting, waiting at the payment step ("Confirming your free pilot" or "Taking your first payment"), empty (no session), first poll, status can't be read | Tab: skip link, header, "Back to the home page" only in the empty state, footer. The page has no controls while waiting. | h1, the intro, then step names as they change. Not percentages. | Not applicable |
| 5 | Failure and retry | failed, retrying, retry request failed, reason unknown | Tab: skip link, header, Retry site setup, footer. Focus lands on the alert when the failure appears. | The alert once, then the button. "Retrying site setup." when pressed. | Not applicable |
| 6 | Stopped | stopped | Tab: skip link, header, "Back to the LocalNodes home page", footer. | h1, then the alert. | Not applicable |
| 6a | Payment needs confirming | held as the browser that made the sign-up, held as another session | Owner: skip link, header, Confirm my payment, footer. Other session: skip link, header, footer. Focus lands on the h1. | h1, then the body once. The page's HTML never holds the payment page's address. | Not applicable |
| 6b | Card declined | declined | Tab: skip link, header, Try again, footer. Focus lands on the h1. | h1, then the alert once. | Not applicable |
| 7 | Welcome | complete, complete with no site address | Tab: skip link, header, Open your site, the guide link, footer. Focus moves to the h1 when the screen appears. | h1, the address, the sign-in line, the button as "Open your site (opens another site)", the three steps as an ordered list. | Not applicable |
| 8 | Organizer guide | page | Tab: skip link, menu, the links inside steps, footer. | h1, then each step's h2 in order; the numbered list is announced as a list of 5. | Not applicable |
| 9 | Site terms and consent | terms page, register form with the box unticked, with the error | Tab: the other register fields, the checkbox (Space toggles it), the "site terms" link inside its label, Create new account. After a failed submit, focus is on the error summary. | The checkbox label and, on error, the message through `aria-describedby`. | Not applicable |
| 10 | Report a problem | empty, error (radio, details, email), too many reports, sending, thank-you | Tab: the four radios as one group (arrow keys inside), Details, Your email, Send report. After a failed submit, focus is on the error summary. | The legend "What's the problem?", each radio, the optional fields' help. The honeypot is not announced. | Paste details and an email: accepted. |
| 11 | Takedown confirmation | confirmation (page), done, error | Tab: skip link, header, then "Keep page published" before "Unpublish this page", then footer. | The page title as h1, the body, then the buttons. | Not applicable |
| 12 | Mails | every mail in section 12 and in "Mail copy" (the sign-up site's mails, the organizer welcome, the report notification) with images off | Not applicable | The subject, the body in reading order, the button's text as its link name. | Not applicable |

## Reason codes

The failure screen (section 5) shows one sentence per failure. This table is the only place a code and its sentence meet: the code is a design-time name for the 23-20 `REASON_SENTENCES` map, and no screen, link or log line shown to a person ever carries it (D-17, T-23-01). The list is the 14 codes of 23-RESEARCH.md Q5: the 9 workflow codes, `unknown`, and the 4 entrypoint codes (also named in the 23-03 and 23-12 plans). Every sentence says what happened in plain words; the next step is always the same and sits under the alert (section 5). None uses a system word.

| Code | Where it happens (design-time note) | Sentence shown to the person |
|------|-------------------------------------|------------------------------|
| `invalid_request` | The setup request failed its own checks | Your sign-up details couldn't be used to set up a site. |
| `coolify_unreachable` | The hosting service didn't answer the address check | Our hosting service didn't answer. |
| `subdomain_taken` | Another site already holds the address | Someone else took the address you chose while we were setting up. |
| `create_failed` | The new site's space was not created | We couldn't create your site on our hosting service. |
| `env_failed` | Settings could not be put on the new site | We couldn't finish configuring your site. |
| `deploy_failed` | The new site would not start | We couldn't start your site. |
| `deploy_timeout` | Starting took longer than 5 minutes | Setting up your site took too long. |
| `install_timeout` | The site started but didn't come up in 10 minutes | Setting up your site took too long. |
| `manifest_failed` | The sign-up details could not be fetched by the setup step | We couldn't finish setting up your site. |
| `install_failed` | The site's own install stopped partway | We couldn't finish setting up your site. |
| `db_not_empty` | A previous attempt left a half-made site behind | We couldn't finish setting up your site. |
| `platform_enable_failed` | The LocalNodes features could not be turned on | We couldn't turn on your site's features. |
| `organizer_failed` | The organizer's account or welcome mail could not be made | Your site is built, but we couldn't create your account on it. |
| `web3_enable_failed` | A practice site's group funds and decisions could not be turned on (pilot web3 B2) | We couldn't turn on your site's features. |
| `web3_check_failed` | A practice site's group funds and decisions did not pass their check: a module or the network off, or the gas sponsor not set up, not answering or its balance unreadable (pilot web3 B3) | We couldn't turn on your site's features. |
| `unknown` | Any failure with no fixed code | Something went wrong on our side. |

Part 3 rule used: "Something went wrong on our side." is the only wording for a failure we can't name. No sentence blames the person.

## Mail copy

The mails the sign-up site sends are rows in section 12 of the Copywriting Contract. The mail the new site itself sends is below. On a sign-up site it goes out when the sign-up app activates the site after the first payment (23-35, B-1), not at install; a manual or demo install still sends it at install. It uses the 22.1-07 template, so its look is fixed; this table fixes its words (D-14).

| Element | Copy | Source |
|---------|------|--------|
| Subject | Welcome to ‹community name› | BRAND.md section 9 |
| Body, first line | Your community's site is ready. | Part 7 |
| Body | Use the button to set your password and sign in. The button works once. | New |
| Button | Set my password | New |
| Heading (h2) | Your first three steps | Same as the welcome screen |
| Steps | 1. Set your password. 2. Open your group. 3. Upload your first files. | Guide steps 1 to 3 |
| Link | Read the organizer guide (goes to the site's `/guide`) | New |
| Footer | Sent by ‹community name› · a community on LocalNodes | BRAND.md section 9 |

Report notification (the mail the report form sends to organizers and the host, Drupal-sent, same template):

| Element | Copy | Source |
|---------|------|--------|
| Subject | A page was reported on ‹community name› | New |
| Body | Someone reported ‹page title›. Reason: ‹reason›. Details: ‹details, or "none"›. | New |
| Button | Review the page | New |
| Second link | Unpublish this page (goes to the takedown confirmation, never acts without it) | Research Q11 |

## Skip link (sign-up site, orchestrator rule C, 2026-11-08)

| Element | Copy |
|---------|------|
| Skip link | Skip to main content |

It is the first focusable element on every sign-up site page. `/error` has no layout or header, so it has no skip link; its main content must be the first focusable region (orchestrator, 2026-11-08). It is visible on focus and moves focus to `<main>`. It matches the Drupal and Open Social wording. Built in 23-39.

## Footers (T-5, 2026-11-08)

- **Web footers** (the sign-up site's AppFooter and the community site's footer block) carry an "Open source" link to `https://github.com/LocalNodes/os-knowledge-garden`, which the orchestrator confirmed public on 2026-11-08. On the sign-up site it replaces "Code on GitHub", which pointed at the org page. The community site footer already has it (22.1-07).
- **Community site web footer** also carries "Site terms" (to /terms) after "Open source" (23-26, orchestrator 2026-11-08).
- **Mail footers** carry no "Open source" link.
- **Mail look:** every mail uses the 22.1-07 template exactly. The community's name sits at the top of the white card in 20px type, with no divider. The footer "Sent by ‹community name› · a community on LocalNodes" sits under the card, on the grey canvas, centred, in 14px `#555555`. Board 9 drew the footer inside the card; that drift is fixed on the canvas, and the template wins.

## Privacy sentence

**Rewritten by Tom (TA-2, 2026-11-08); use exactly the text below.** The orchestrator changed the word encrypted in Tom's text to "a scrambled form", because the invite list is a keyed hash, not encryption. It goes in the "Where" part of the Privacy section in LANDING.md §3.9.

> When you ask for a sign-in link, we keep your email on Upstash for up to two hours so the link only works for you. Our invite list keeps only a scrambled form of each address. Stripe handles your card details at checkout; LocalNodes never sees or stores them.

The earlier draft and its notes, superseded:

> **If you're invited:** we keep a scrambled form of your email on our invite list at Upstash, the data service our sign-up site uses. When you ask for a sign-in link, we also keep your plain address there for up to 2 hours, so the link and checkout use the address your invite was sent to.

Notes for Tom (not part of the sentence):
- It says what Upstash holds for the invite list only. Payment details are held by Stripe at checkout and are not in this sentence; say if the Privacy section should name Stripe too.
- The scrambled form is a keyed hash, so someone who read it still couldn't turn a list of addresses into a match. The sentence doesn't say how.
- The invite-link mail and the "room is available" mail carry an unsubscribe link, as the section's standing rule says.

## Billing copy (B-1), approved 2026-11-08

The B-1 copy above (the "Taking your first payment" step, section 6a held, section 6b declined, and the section 12 card declined, confirm your payment and renewal rows) comes word for word from the draft in 23-ORCH-OUTBOX.md, entry "revised plan delta for Tom's billing rules (B-1 in, B-2 split)", "Draft copy". The orchestrator approved it as written under rule C on 2026-11-08 (23-RULINGS-1108.md, afternoon), with one change: on the held screen, the browser that made the sign-up also gets the "Confirm my payment" button (Tom's answer 3; the draft had no button there). Every new string passes the voice and banned-claims fixtures (`npm run check:claims`).

Not in Phase 23: the paused page and the day-14 and day-27 warning mails. They belong to B-2's pause and removal, which the orchestrator split out (gate plus todo, answer 1); the paused page is a page of the community site, not of `/success`.

**Open copy questions (no approved wording; nothing here is built from invented words):**
**Answers (orchestrator, 2026-11-08); these rows are approved under rule C:**
- **Q-B2:** the section 3 row "Paid sign-ups not open yet" reads "We're not taking paid sign-ups yet. If you have a code, enter it above."
- **Q-held-expiry:** two new rows. The declined screen is not reused.

  | Element | Copy |
  |---------|------|
  | Payment not confirmed: browser title and h1 | We've Removed Your Site (orchestrator, rule C, 2026-11-08: matches the mail subject) |
| Payment not confirmed (page, /success) | We didn't get your payment confirmation in time, so we've removed your site. You weren't charged. Then the button "Try again", linking to `/invite`. |
  | Payment not confirmed (mail) | Subject "We've removed your site". Body: "We didn't get your payment confirmation in time, so we've removed your site. You weren't charged." Then the button "Try again", linking to `/invite`. One mail only. |

- **Q-time:** Tom's format rule is 12-hour, lowercase am/pm, with the time zone, for example "November 9, 2026 at 4:15pm MST".
  - **Page:** the reader's own zone, formatted in the browser.
  - **Mail:** the zone captured at checkout (`Intl.DateTimeFormat().resolvedOptions().timeZone`, stored on the provision record), falling back to UTC.
  - Test both, plus the fallback.
- **Q-23h:** confirmed. Stripe's 23-hour limit wins, and the page shows the real deadline.
- **Q-live-wording:** keep both lines as they are.
- **Q-code-on-decline:** decided after the 23-22 dry run; it is a 23-22 exit question.

## Open points for Tom at the canvas review

These are only things the plans did not settle. Each has a default that the build uses unless Tom says otherwise.

1. **Page titles in Title Case** on the sign-up pages (see Scope). Default: Title Case, as 22-UI-SPEC Part 6.
2. **A "Get help" link in the footer of every sign-up screen** (SC 3.2.6 asks for help in the same place on every screen). The footer has no help or contact link today, and the old failure text "Please contact support." is removed. Default: add "Get help" to the AppFooter next to "Privacy", opening an email to the address Tom names. The only LocalNodes address in the code today is hello@localnodes.xyz, used as a sender.
   - **Decided (T-1, 2026-11-08):** `mailto:hello@localnodes.xyz`. The same address is the reply-to on every mail the sign-up site sends. It receives mail (Cloudflare Email Routing, forwarded to Tom).
3. **Report details are optional**, so a rights holder isn't stopped by a required box. Default: optional.

Build note for the orchestrator (not a question for Tom): the full-server state in section 3 has no checkout button, as plan 23-01 asks, but plan 23-17 records the waiting address only inside create-checkout. See the "Full server" row in the sign-up UI Considerations table for the fix 23-17 needs.

## Review record

| Item | Status |
|------|--------|
| Canvas review (TA-1) | Approved with changes, 2026-11-08 (T-1 to T-5 in `23-RULINGS-1108.md`, applied above). The reviewed artifact was the nine-board Design canvas. The T-3 copy was signed off by the orchestrator (ruling C); Tom sees it in the 23-22 recording |
| Privacy sentence (TA-2) | Rewritten by Tom, one word corrected by the orchestrator; text above |
| Page titles in Title Case | Approved (Board 2, R4) |
| Footer "Get help" link and its address | `hello@localnodes.xyz` (T-1); also the reply-to |
| Report details optional | Approved (Board 8) |

## Billing copy additions for 23-43 (orchestrator, rule C, 2026-11-09)

| Element | Copy | Truth condition |
|---------|------|-----------------|
| P1 Refund mail: subject | We've refunded your payment | |
| P1 Refund mail: body | We couldn't finish setting up your site, so we've refunded your payment in full. Then the button "Try again", linking to localnodes.xyz/invite. No unsubscribe link; reply-to hello@localnodes.xyz; one mail (Idempotency-Key refund-mail-{provisionId}). | "in full": the refund amount equals the amount captured, asserted by a test. If activation landed late (`lateActivation`), the body must not say the site wasn't set up: send only "We've refunded your payment in full." plus "Try again". |
| P2 Refunded page: browser title and h1 | We've Refunded Your Payment | |
| P2 Refunded page: alert and button | We couldn't finish setting up your site, so we've refunded your payment in full. Then the primary button "Try again", linking to /invite. Focus on the h1; no role="alert"; polling stops. | Same as P1. |
| P3 Removing page: browser title and h1 | Removing Your Site | |
| P3 Removing page: alert and button | We didn't get your payment confirmation in time, so we're removing your site. You weren't charged. Then the primary button "Try again", linking to /invite. Polling continues; the page switches to "We've Removed Your Site" once the delete is confirmed. | "You weren't charged": assert that no capture exists before showing it; otherwise use P2's refund wording. |
| P4 Removed mail timing | The approved "We've removed your site" mail is sent only after the workflow reports deleted or gone. A refused or failed delete sends no mail and is flagged for a person. | |
| P5 Zero-charge pilot whose site never activated | Reuse the approved Stopped mail and Stopped page word for word. | Nothing was charged, and the card is detached. |
| P6 Refunding page: browser title and h1 | Refunding Your Payment | Shown only while status is `refunding` (orchestrator, rule C, 2026-11-09). |
| P6 Refunding page: alert | We couldn't finish setting up your site, so we're refunding your payment. (Neutral alert, no button; polling continues; switches to P2 once the refund has succeeded. The same screen stays while a refund problem waits for a person.) With `lateActivation`: "We're refunding your payment." | |
