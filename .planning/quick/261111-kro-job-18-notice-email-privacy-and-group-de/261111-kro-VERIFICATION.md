---
status: human_needed
---

# Job 18 accepted revision verification

2026-11-11. Build-lane checks only. The independent Claude review and 48/48 real-site receipt at d2db2f58 are attributed to the orchestrator; the new head has not had its rebuild/acceptance rerun.

| Review requirement | Current evidence | Status |
| --- | --- | --- |
| Remove invalid queue schema setup | Known two-error runner log; fixture now relies on actual DatabaseQueue createItem | Changed; kernel rerun pending |
| Departure marker bounded to eight days | First-failing deterministic expiry/boundary and timestamp tests | Local pass |
| Membership insertion clears that uid/group marker | Actual hook unit case; real rejoin kernel assertions | Unit pass; kernel pending |
| Cron deletes old markers, preserving current ones | Actual hook with mixed-age/mixed-user records | Local pass |
| No change to never-member mail | Recent/expired marker cases and other uid/group coverage | Local pass |
| No core/advanced queue scans or rewrites | Passes removed from remove(); kernel full-table snapshots | Source checked; kernel pending |
| Stored digest deletion and send guards remain | Existing SQL fixture plus filtering/dispatch unit cases | Unit pass; kernel pending |
| Cleanup errors cannot stop departure or reveal text in logs | First-failing Throwable hook test; class/code-only log expectation | Local pass |
| Allowed recipient reaches upstream parent | User isBlocked expectation is satisfied only by the parent method | Local pass |
| Locale issue recorded as launch gate | Private pending todo, explicitly unrun and English-pilot scope | Done |
| Complete local unit regression | 390 tests / 5,222 assertions | Pass |
| Complete runtime suites on revised head | Fresh platform-unit/platform-kernel request files | Pending runner |

Syntax, service YAML and scoped whitespace pass. No new schema, config import, update hook, entrypoint command, deployment or direct Docker/DDEV use. Source will remain on the requested committed head while the runner executes. AI-kernel's earlier request is read when a numeric exit arrives; no result is invented from an empty log.

Latest kernel follow-up: a650b72e's two failures are now attributed to the abstract-method mock. The replacement contains no mocks and installs only schemas from explicit enabled providers (system/user/group, advancedqueue, localnodes_notice_test). Concrete fixture class and its digest schema load locally; field creation requires the actual kernel container and is deliberately not simulated. PHP/YAML/whitespace pass. The prior host unit pass applies to identical production/unit source; only platform-kernel is requested this round, per the orchestrator.
