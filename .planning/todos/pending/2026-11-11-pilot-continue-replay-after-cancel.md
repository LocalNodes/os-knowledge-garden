---
created: 2026-11-11
title: The pilot continue page says "Done" for a continued subscription that was later canceled
area: onboarding
gate: launch
source: Codex review of localnodes-onboarding fd9f799, LAUNCH finding, 2026-11-11
---

## Problem

`server/utils/pilot-end.ts` `judge()` returns `continued` whenever the subscription's metadata says `pilot: continued`. It does not look at the status or `cancel_at`. Suppose an organizer continued and the subscription was later canceled, or someone set a new `cancel_at` in the dashboard. Opening the old link then shows "Done. Your site stays open", while the subscription is ending or has ended. The update-error branch (`again.metadata?.pilot === 'continued'`) has the same gap. Nothing is charged wrongly. The page only tells the organizer the wrong thing. With a handful of invited pilots and no one canceling by hand, it cannot happen in the pilot.

## Solution

When the metadata says continued, answer `continued` only while the status is active and `cancel_at` is empty. A canceled subscription answers `ended`. A rescheduled `cancel_at` answers `ended`, or a new state that says "write to us". Apply the same check in the update-error branch. Add regressions for a canceled subscription and for a rescheduled cancellation.
