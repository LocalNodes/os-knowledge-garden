---
created: 2026-11-11
title: A free pilot's subscription renews at full price when its three free months end
area: onboarding
gate: launch
source: orchestrator answer (a) to "23-22: there is no route that removes a healthy test site", 2026-11-11, 23-ORCH-INBOX.md
status: resolved
resolved: 2026-11-11
resolved_by: onboarding pull request #11, merged as main a9e55ba and deployed 2026-11-11 (a free pilot ends by itself at a frozen cancel_at unless its organizer presses "Keep my site"; Codex MERGE)
---

## Problem

A pilot's subscription is created when the site is ready (`localnodes-onboarding/server/utils/billing.ts:942`), with the single-use pilot code as its discount (`billing.ts:270-282`). The runbook's pilot coupon is 100% off, repeating for 3 months. The card was saved at the setup-mode checkout. So in the fourth month Stripe bills the saved card at the full price, with no step in between, unless something changes the subscription first. This needs no paid sign-up and no flag: it happens to an invited, free pilot.

Today the only guard is the "B-2 date" row of `scripts/reconcile-signups.mjs`, which lists each discount's end date and warns inside 14 days. That works only if someone runs the reconciliation and acts on the row.

## Solution

Decide before the first real pilot's discount is within a month of its end (the reconciliation's "B-2 date" row gives the date; the first possible date is three months after the first real pilot is ready):

- what a pilot pays after the free months, and whether they are asked first (this is B-2, billing after the pilot time);
- the mail that tells a pilot the date and the price in good time, and how they say no;
- until B-2 ships, a runbook line for the person on duty: what to do with a "B-2 date" warning (extend the discount, or cancel at the period end), and who decides.

Also check the pilot terms and the sign-up screens say what happens after the free months. A card charged without a clear word beforehand is the outcome to rule out.

**Pitch promise (2026-11-11):** the four pitches on hub now say a pilot is not charged after the three free months unless the community chooses to continue. The code must match that before any pilot site is provisioned.

## Resolution (2026-11-11)

Fixed in onboarding a9e55ba: the pilot end is frozen at checkout, the subscription is created with that cancel_at, and only the continue POST clears it. Still open as a 23-22 row: "Pilot end: test clock" (Task 2 step 5a) shows it on Stripe; until then reports say "the rule holds by design, not yet shown on Stripe".
