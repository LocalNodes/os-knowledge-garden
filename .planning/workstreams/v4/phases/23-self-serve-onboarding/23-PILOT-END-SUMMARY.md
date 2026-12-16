---
phase: 23-self-serve-onboarding
plan: PILOT-END
status: complete-with-unverified-row
completed: 2026-11-24
mode: done in substance before this lane; checked, not rebuilt
---

# Pilot-end summary: a free pilot ends unless its organizer says yes

**Built and merged in the sign-up app** as `a9e55ba` "a free pilot ends by itself unless its organizer says yes (#11)" and `daba086` "a lapsed pilot's site stays 30 days; the notice says so and reconcile prints the notice and removal dates (#12)" (register U4: "A lapsed free pilot stays up 30 days, then is removed after a written notice"). The late yes followed as `5d5f6a3` (#19).

## Evidence (onboarding hub `main` `a7796d7`)

- `server/utils/billing.ts:291`: a pilot's subscription is created with `cancel_at` and `proration_behavior: 'none'`.
- `server/utils/billing.ts:710,784`: a pilot whose `pilotEndsAt` is missing, unreadable or too close is refused with `no_pilot_end` (fails closed).
- The notice, the continue page and the end handling are the files the plan names (`pilot-end.ts`, `pilot-continue-flow.ts`, webhook and reconcile).

## Unverified

The plan's own "Not verifiable here: a test-clock pass" (`cancel_at` with `default_incomplete`, the $0 shortened period, clearing the end, the first charge date after a yes) needs a Stripe test clock with a test key. It is a 23-22 dry-run row; 23-22 needs the hosting server and Stripe test keys, so this lane skipped it. Still open.
