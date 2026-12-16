---
phase: 23-self-serve-onboarding
plan: 21
subsystem: launch runbook, the read-only sign-up reconciliation, the OpenRouter probe's provider pins, the TA-5 check script
tags: [runbook, reconciliation, stripe, upstash, openrouter, vercel, codex-review, pilot-grade]
status: complete, with the D-11 row open by the orchestrator's ruling (it is the first step of 23-22)
completed: 2026-11-11
requires:
  - 23-43 (the lifecycle lock, the refund statuses and the reconcile:flags kinds the reconciliation reads)
provides:
  - ".planning/gtm/LAUNCH-RUNBOOK.md: the five launch steps, every set-up step, the daily routine, and a 'Before the dry run' list"
  - "../localnodes-onboarding/scripts/reconcile-signups.mjs: read-only comparison of Redis sign-up records, the sweep indexes and Stripe; prints no address"
  - "scripts/ops/openrouter-probe.mjs sends the same provider pins as PrivateOpenRouterClient::withPrivacy()"
  - ".planning/workstreams/v4/phases/23-self-serve-onboarding/ta5-check.sh: Stripe mode and webhook events of the deployed key, printed without any key"
  - "23-RUNBOOK-DRYRUN.md: the dry-run record, with the sitting A sign-offs filled in"
affects: [23-22, B-2, the two launch-gate todos of 2026-11-11]
requirements-completed: []
plan_head_before: 4b4a645   # onboarding lane/phase-23
plan_head_after: 6995ce2    # onboarding lane/phase-23, not pushed (the orchestrator merges it)
---

# 23-21 summary: the launch runbook, the reconciliation and the sign-offs

## What exists now

- **The runbook** (`.planning/gtm/LAUNCH-RUNBOOK.md`). Each step names who does it, the one command, the expected result and the undo. A stuck sign-up record is never repaired by hand: every such line reads "stop and tell the orchestrator; do not edit Redis by hand".
- **The reconciliation** (onboarding `scripts/reconcile-signups.mjs`, commits `ebd33d0` test first, `c4db33b`, `5069727`, `6995ce2`). It only reads. 36 tests; a `zrem` put into it on purpose failed 30 of them, then the file was restored. Suite: 2505 passed, 152 skipped. Typecheck: 12 lines, as before.
- **The probe pins** (fresh3 `7711c2c8` test first with 11 of 16 failing, then `094cd712`). The probe reads the pins from the same YAML the PHP client uses.
- **The TA-5 check** (`ta5-check.sh` in this folder; its sha256 is in the runbook). Tested here with stand-ins for Vercel and Stripe: a good answer, a key Vercel will not hand back, an empty key, a missing key, a 401, no endpoint, and a key given by hand. A fake key never appeared in any output.

## Reviews (Codex alone, read-only sandbox)

- Plan: REVISE with five findings, all true and fixed; PROCEED on the fix diff.
- Code and runbook, pilot bar: FIX with three findings (a fallback that would have shown a new secret; a wave "undo" that did not stop invited free pilots; a "clean report" gate that failed every healthy pilot). Fixed in `ba873c6a`; MERGE on the fix diff. One fix round of two used.

## Where the work left the plan

1. **Task 3 did not run here.** desktop-dev has no Vercel CLI. The orchestrator ruled (2026-11-11, inbox entry "the TA-5 check needs Vercel access", answer (c)) that the check is the first step of 23-22, run by the orchestrator on the laptop, and that the script's output plus the orchestrator's "on record" fill the D-11 row with no "confirmed" from Tom. So this plan's automated verify for Task 3 (it greps for "confirmed by Tom") does not pass, on purpose. The other sign-off rows are filled from 23-TOM-ASKS.md.
2. **The script changed after its first hash.** Vercel does not hand back production values marked Sensitive, so the script now says so and takes the key from `TA5_STRIPE_KEY` (typed with `read -rs`, never shown). It also stops with a plain line when Stripe refuses or no endpoint exists. The first hash (`15f7122a…`) is void.
3. **No repair commands in the runbook.** The orchestrator's pilot-grade ruling parked the repair command (23-44) and the live hard paths (23-23) as launch-gate todos, due before `NUXT_PAID_SIGNUPS_ENABLED` is ever set.
4. **Names followed the code**, not the plan: env keys `NUXT_STRIPE_SECRET_KEY`, `NUXT_UPSTASH_REDIS_URL`, `NUXT_UPSTASH_REDIS_TOKEN`; "triggered, no run" keys on status and 15 minutes since `updatedAt`; Stripe session filter keeps mode `setup`.

## Not checked

- About ten runbook commands are marked "(syntax unchecked)". 23-22 checks the ones it uses.
- The reconciliation has never read a live Upstash or Stripe answer. 23-22 is its first run.
- The probe's tests hard-code the four pins, so a pin refresh must update them.

## Hand-offs

- **B-2 (billing after the pilot year):** it must give every kept, unsubscribed site a billing home before the first full-price renewal. Until then such a site has no subscription, and its `late_activation…kept` flag stays in the reconciliation list.
- **Before paid sign-ups:** `.planning/todos/pending/2026-11-11-signup-repair-command-before-paid-signups.md` and `2026-11-11-live-hard-paths-before-paid-signups.md`.
- **23-22:** starts with the D-11 row. See the runbook section "Before the dry run".
