---
created: 2026-11-11
title: A pilot end notice can go out twice if Redis and Stripe both fail for over 24 hours after a send
area: onboarding
gate: launch
source: lane, from the fix for Codex's PILOT finding on fd9f799 (commit a5fc112), 2026-11-11
---

## Problem

`sweepPilotNotices` keeps each notice in Redis (`pilot-notice:mail:<sub>`) before sending it, and after an accepted send it records `sentAt`. Retries resend the same body under the same Idempotency-Key, and Resend delivers it once, but only for 24 hours. Take this sequence: the send is accepted, the Redis write of `sentAt` fails right after a Redis write that worked, and the Stripe mark then keeps failing for more than 24 hours. A later run then sends the notice a second time. With a handful of pilots, that needs two outages at once.

## Solution

If it matters at launch: write `sentAt` before the send, as a "sending" state, and treat an old "sending" record as sent once Resend can confirm it (Resend's GET /emails lists by id), or as sent after 24 hours with a reconcile row for a person to check. Until then, the reconcile report's "pilot ended" rows catch anything odd.
