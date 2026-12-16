# Free pilot end: the words (FOR TOM, 2026-11-11)

**In short.** A free pilot now ends by itself, and nobody is charged unless they say yes. These are the words an organizer sees: one email about 14 days before the end, and one page behind its button. They are drafts. Change any line and the lane will copy it in word for word.

Where they live in `localnodes-onboarding` (commit `fd9f799` on `lane/phase-23`):
- The email: `server/utils/mail-copy.ts`, `buildPilotEndMail`.
- The page: `app/utils/pilot-continue-flow.ts`, `PILOT_CONTINUE_COPY`.

`{date}` is the pilot's end, written like "March 12, 2027". `{price}` is the plan's price, written like "$20 a month".

## The email (about 14 days before the end)

Subject: **Your free LocalNodes pilot ends on {date}**

> Your free pilot ends on {date}.
>
> If you'd like to keep your site after that, choose "Keep my site". From then on it costs {price}, charged to the card you saved when you signed up.
>
> **[Keep my site]**
>
> If you do nothing, we won't charge you anything. Your site stays open for 30 days after that so you can export what you need, and we'll write to you at least a week before we remove it.
>
> Questions? Reply to this email.

## The page the button opens (`/pilot/continue`)

Title: **Keep your LocalNodes site**

While it loads: "Checking your pilot…"

Before the yes:
> Your free pilot ends on {date}. If you do nothing, we won't charge you anything.
>
> To keep your site after that, choose "Keep my site". From about {date} it costs {price}, charged to the card you saved when you signed up.
>
> **[Keep my site]** (while it works: "Keeping your site…")

After the yes:
> Done. Your site stays open, and from about {date} it costs {price}, charged to the card you saved. Questions? Write to hello@localnodes.xyz.

If the pilot has already ended:
> Your free pilot has already ended, so we can't keep the site from this link. Write to hello@localnodes.xyz and we'll help.

If the link is broken or forged:
> This link doesn't work. Write to hello@localnodes.xyz and we'll sort it out.

If something fails on our side:
> Something went wrong on our side. Try again in a minute.

If the price can't be read, "{price}" becomes "the full price".

## Why "from about"

The first full-price charge falls a day or two after the date shown. The end is set two days before the paid period would start, so a pilot never runs into a period it would pay for. The page says "about" for that reason. The email says "from then on".

## Two promises these words make

1. **"We'll write to you at least a week before we remove it."** Nothing sends that mail automatically. When a pilot ends, the reconcile report shows a "pilot ended" row with the notice date (end + 23 days) and the removal date (end + 30 days). A person writes the notice and removes the site by hand, as the launch runbook's "Removing a lapsed pilot's site" says (todo `2026-11-11-healthy-site-removal-route.md`).
2. **"Your site stays open for 30 days … so you can export."** The site is not stopped when the subscription ends. It stays up, unchanged, for 30 days. Until the 22.2 lane's export command ships, the notice says "ask us for a copy".

If either promise should change, change these lines and the lane will change the code to match.

## The day after an unpaid pilot ends (pilot-sheet question 13, 2026-11-11)

From the code (onboarding `lane/phase-23` at `961c9a1`):

- **Stripe ends the subscription and nothing else happens.** The subscription carries `cancel_at`, so Stripe cancels it on its own. The sign-up app does not hear about it: the webhook takes five events and `customer.subscription.deleted` is not one of them. No sweep step looks at ended pilots.
- **The site is untouched.** It keeps running on the server, at its address, with every page, member and the AI assistant working as before. The Drupal site knows nothing about billing, so a member who opens it the next day sees exactly what they saw the day before: no notice, no banner, nothing read-only.
- **What removes it, and when: nothing, until someone removes it by hand.** The guarded teardown route (`/api/teardown-check`) answers yes only for a failed build, a declined or held first payment, or a failed activation, so the teardown workflow refuses a lapsed pilot. The only signal is the reconcile report's "pilot ended" row, marked for a person for 60 days after the end. A person writes to the organizer (the mail's promise) and removes the site in Coolify (todo `2026-11-11-healthy-site-removal-route.md`).
- **The export the mail mentions does not exist.** "Your site stays open so you can export what you need" (`server/utils/mail-copy.ts:327`) has no export tool behind it; see the homepage line in the orchestrator's pilot-sheet item 2.

**For Tom (not to build now):** how long a lapsed site stays up, and whether it goes read-only first.

**Tom's ruling (2026-11-11):** when a free pilot ends and the organizer has not said yes, the site stays up unchanged for 30 days, then it is removed after a written notice. Not read-only first. The notice goes out at least 7 days before the removal. The email above (onboarding commit `62523e9`), the launch runbook's "pilot ended" row and the pilot offer draft say the same thing.
