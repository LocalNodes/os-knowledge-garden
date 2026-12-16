---
created: 2026-11-11
title: A route that removes a healthy site (a pilot leaves, or we take a site down)
area: onboarding
gate: launch
source: orchestrator answer (a) to "23-22: there is no route that removes a healthy test site", 2026-11-11, 23-ORCH-INBOX.md
---

## Problem

Nothing in the product removes a site that is running well. `teardown-instance.yml` is started by the sweep for four reasons only: `build_failed`, `declined`, `held_expired` and `activation_failed` (`localnodes-onboarding/server/utils/lifecycle.ts:192`). A healthy site reaches none of them. The word "takedown" in this project means the page report of 23-05 (a host unpublishes one imported page); it never removes a site. `.planning/gtm/LAUNCH-RUNBOOK.md` has no removal procedure.

So when a pilot leaves, or we must take a site down, a person has to cancel the subscription in Stripe and delete the app in Coolify by hand (D-18: a Coolify delete needs Tom's OK). The sign-up record is left to age out, and no sweep knows the site is gone. The 23-22 dry run removes its own test site this way, by the orchestrator's hand, and records it as a hand removal.

## Solution

One removal route under the lifecycle lock: a fifth teardown reason (working name `host_removed`), raised by a small script or an admin action, that cancels the subscription first and then runs the existing teardown and its report. It is money-path code: a plan, tests first, the rule table (`tests/unit/subscription-rule.test.ts`) extended, and a Codex review. It is close kin to the repair command (`2026-11-11-signup-repair-command-before-paid-signups.md`); plan them together. Add the procedure to the runbook, with who may ask for a removal.

Due: before `NUXT_PAID_SIGNUPS_ENABLED` is ever set, and sooner if a real pilot asks to leave (until then the runbook must at least say the two hand steps and their order: cancel in Stripe first, then delete the app).
