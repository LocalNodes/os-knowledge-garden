---
created: 2026-11-11
title: The live hard-path run (parked plan 23-23) before NUXT_PAID_SIGNUPS_ENABLED is ever set
area: onboarding
gate: launch
source: orchestrator ruling "pilot grade before launch grade", 2026-11-11, 23-ORCH-INBOX.md
---

## Problem

Do this before `NUXT_PAID_SIGNUPS_ENABLED` is ever set to true. Plan `23-23-PLAN.md` (`.planning/workstreams/v4/phases/23-self-serve-onboarding/`) runs the hard paths live in Stripe test mode: declined cards, held payments, the automatic refund and site removal, and the rest of its list. The first pilots are invited and free, so none of these paths can run for them, and the plan is parked, not cancelled.

## What to do when it is taken up

1. Build the repair command first (todo `2026-11-11-signup-repair-command-before-paid-signups.md`): this run stages a refund, and a stuck record must have a safe tool.
2. Update `23-23-PLAN.md` against the code as it then stands (it predates 23-43: five sweeps, `reconcile:flags`, the refund states), then one Codex plan review with the money rule quoted: "A sign-up never leaves every sweep while its Stripe subscription can still renew."
3. Tell the orchestrator first what needs Tom's hands. Check test mode the way 23-21's TA-5 check does before anything is charged.
4. Use `scripts/reconcile-signups.mjs` after each staged path and keep its output as evidence.

## Also check then (Codex review of 23-21, 2026-11-11, "later" lines)

- The runbook's refund entries: tell an automatic refund that is still pending apart from a refund problem before telling a person to finish a refund by hand.
- A cancel that fails at the same time as a late activation: the kept-site line "this site has no subscription" is then not true. Review that line.

## Moved out of 23-22 (orchestrator answer, 2026-11-11)

The orchestrator trimmed `23-22-PLAN.md` to the pilot path (inbox entry "23-22: what the dry run needs from you and Tom", answer (a) with one addition). The six items below were in the old plan or in the options list for it. Each is copied here with the old plan's wording, so that the plan taken up from this todo (23-23 as updated) can start from it. The old wording predates 23-43 and the pilot ruling; check every line against the code as it then stands before using it. In the quotes, "Task 1" and "Task 2" mean the old tasks of 23-22.

### 1. The invited paid tracer, and the first payment at ready

Old truth (must_haves, billing rows): "Billing rows (B-1 and the B-2 gate; 23-32, 23-35, 23-38): with NUXT_PAID_SIGNUPS_ENABLED unset, a paid invited sign-up (no code) is refused at checkout with no Stripe session; the flag is then set to true for this test-mode run and back to false at the end, both recorded. For sign-up A, the subscription is created only after the site reports ready, its first invoice is paid off-session, the progress page shows "Taking your first payment", the organizer cannot sign in and has no welcome mail before the payment, and one welcome mail arrives after it (with the activation call's tries recorded)."

Old Task 1 (tracer), the paid sign-up: "From that inbox, follow the link, press "Continue to sign-up", name the community "Dry run A reading circle", describe it as a reading group that meets online, take the suggested page types (edit one), keep the default AI, choose subdomain dryrun-a- plus the date, check that the price line above "Continue to card details" matches the Stripe test price, and save Stripe's test card 4242 4242 4242 4242 on the setup-mode checkout. While /success shows progress, open the Stripe test dashboard: the customer exists with a succeeded SetupIntent (record its usage), and there is no PaymentIntent, no invoice and no subscription for that customer."

Old Task 1, the billing part: "During sign-up A, record that the progress page reaches "Taking your first payment" and that the subscription and its first invoice appear in the test dashboard only after the site's ready callback (Vercel log line times), with the invoice paid off-session. Before the welcome mail, try to sign in on the new site with the organizer's name and a reset request: refused (blocked account); after the payment, one welcome mail arrives, and drush state:get localnodes.organizer_activated (SSH, read only) is set. Record the activation call's first-try answer and how many tries it took (23-32 hand-off: Cloudflare must let it through). Row names: "Paid sign-ups gate: refused while off", "First payment at ready", "Welcome only after payment"."

Old verify for these rows: `grep -q 'Paid sign-ups gate: refused while off'`, `grep -q 'First payment at ready'`, `grep -q 'Welcome only after payment'` on `23-RUNBOOK-DRYRUN.md`.

Note for the next author: the refusal while the flag is off stays in 23-22, as a no-coupon invited sign-up that is refused with nothing charged. What moves here is the other half, the flag turned on and a real first payment at ready.

### 2. The decline card `4000 0000 0000 0341`

Old Task 2: "make a single-use test promotion code on a 50%-off test coupon, attach it to a third test invite with add-pilot --test, sign up with it (subdomain dryrun-code- plus date) and the card 4000 0000 0000 0341". The old must_haves said: "The declined, 3DS, teardown and renewal rows are 23-23's".

### 3. Code redemption on decline

Old truth: "A coded sign-up with a partial-discount test code and card 4000 0000 0000 0341 records the promotion code's times_redeemed before and after the decline (code redemption on decline)."

Old Task 2: "record the code's times_redeemed before checkout, after the declined first payment, and after the teardown (row "Code redemption on decline: <before>/<after>"); if it went up, report it to the orchestrator for the open copy question Q-code-on-decline in 23-UI-SPEC.md."

Old footer, "Orchestrator answer, 2026-11-08 (Q-code-on-decline)": "Exit question for this dry run: does Stripe count a pilot code as redeemed when a declined first payment's subscription was created? Record the answer with evidence. If it does, raise it in the inbox. The declined mail would then need approved wording telling coded sign-ups to ask for a new code."

Old verify: `grep -qE 'Code redemption on decline: [0-9]+/[0-9]+'`. Note for the next author: the code is counted as redeemed when the subscription is created at ready (header of `server/utils/promo.ts`), not at checkout, so the "before" and "after" readings must be taken on either side of the first payment attempt.

### 4. The staged teardown

The old plan had no separate teardown step. The teardown was the automatic one that the declined coded sign-up in item 3 sets off: "Add the ledger row and the teardown run id." and, in the code-redemption reading, "after the teardown". The inbox options list calls this the staged teardown. The same teardown also needs the refund path of 23-43 (the `refunds` sweep) checked against a real staged refund, which is why the repair command comes first (item 1 of "What to do when it is taken up"). The old threat and prohibition lines that apply: "MUST NOT delete a Coolify app without Tom's OK, outside the D-18 note's two automated cases (teardown-instance.yml, 23-36)", and the ledger rule "Every site created is listed in OPS-DIAGNOSIS.md for keep or retire; none is deleted without Tom's OK except by the two automated cases of the D-18 note (23-36), each recorded with its workflow run".

### 5. The never-activated 24-hour case

The old plan had no step for it. The inbox option (c) named it: a staged removal triggered "by an activation that never comes (24 hours of waiting)". Its runbook flag is `site_never_answered` (the site did not answer over HTTPS within 24 hours of being ready, no card charged). The only old wording that touches it is the activation record in Task 1: "Record the activation call's first-try answer and how many tries it took (23-32 hand-off: Cloudflare must let it through)."

### 6. Anything that sets `NUXT_PAID_SIGNUPS_ENABLED` or `NUXT_LAUNCH_OPEN`

Old Task 1: "then set the flag to true and redeploy, and record both values." Old Task 2: "At the end of this task set NUXT_PAID_SIGNUPS_ENABLED back to false (or remove it) on Vercel production, redeploy, and record it (row "Paid sign-ups gate: back to false")." Old verify: `grep -q 'Paid sign-ups gate: back to false'`. The old plan never set `NUXT_LAUNCH_OPEN`; the new plan forbids both.

Also moved with items 1 to 3, from old Task 2, the follow-up that needs the flag on: "Then, with a second test invite, enter the same code and confirm the refusal message before checkout and that no Stripe session or workflow run starts". The pilot-path version of this check stays in 23-22; it does not need the flag.

### The old QStash note

The old plan expected four count lines ("QStash schedule: four steps": stops, held, billing, teardowns) and its truth said "one count line per step (stops, held, billing, teardowns)". 23-43 added the refunds sweep, so the sweep runs five steps, and 23-22 now expects five (the dry-run row reads "five count lines"). This still matters here: the refunds line (`due refunded pending problems tornDown busy cleared errors waiting`) is the one a staged refund shows, so the hard-path run must read five lines, not four.
