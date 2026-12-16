---
status: human_needed
---

# Job 36 verification

2026-11-11. Build-lane checks, not independent review.

- Locked package and four module paths verified locally against composer.lock; no package/lock change.
- Required dependencies and absent follow-tag pair checked in the focused unit. Failure observed before implementation.
- Real install-helper config writes from absent/outside settings produce enable_add_to_calendar true and allowed_calendars exactly [ical]. No other config object written; idempotence checked. Missing-helper errors observed before implementation.
- Profile privacy defaults and search/mention flag left upstream-owned. No tag seeds or follow modules added.
- All four mail/activity hook paths inspected; only calendar email preprocessing found, which attaches styles without creating mail.
- Focused units, syntax and whitespace pass; complete platform unit outcome and runner receipt belong in the inbox after completion. Full browser fresh install is assigned to the orchestrator, not claimed here.
- Assistant tag-name exclusion is a source inference; actual rendered/indexed text remains UNVERIFIED without a configured site.

One code commit; keep the requested head fixed for platform-unit. No STATE, old inbox/pause history, upstream edits or deployment included.

Local full platform-unit: OK (394 tests, 5244 assertions). Focused final unit: OK (3 tests, 16 assertions), including normalized dependency names for forbidden follow modules. No kernel/browser/full-install pass claimed.
