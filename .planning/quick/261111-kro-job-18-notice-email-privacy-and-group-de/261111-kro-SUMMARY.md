---
status: incomplete
---

# Job 18: accepted review revision ready for runner

2026-11-11. The orchestrator reports that the built d2db2f58 image passed the independent real-site acceptance kit (48/48, six immediate/daily/weekly scenes), platform-unit passed 388 cases, and platform-kernel had 263 cases with two errors at the new fixture's invalid system.queue schema installation. These are receipts for d2db2f58, not for this revision. AI-kernel request 20261111T223655Z is still pending a numeric exit as last checked.

The accepted revision stores timestamped departure markers, ignores markers older than eight days, clears a marker on actual membership insertion, and purges expired markers in cron. Time is injected for deterministic boundary tests. Never-member managers retain their existing behavior. Rejoining allows earlier queued notices, as ruled.

Both core and advanced queue scans/rewrites and the removeRecipient helper are removed. Only the uid-indexed stored-digest row deletion remains in remove(). Existing immediate/deferred/digest delivery guards remain, so queue batch recipient lists are never materialized or changed by membership deletion. Kernel snapshots compare both full queue tables before/after removal; other-group digest filtering and rejoin are tested separately.

The fixture now lets DatabaseQueue create its own table on createItem, rather than asking system_schema for an undefined table. Both real removal APIs remain covered. Cleanup failure is caught by the predelete hook and logged as exception class/code without member text. An allowed-recipient unit case proves execution reaches the actual upstream immediate parent; it would fail if the wrapper suppressed every call.

The locale customization concern is recorded, not fixed, in .planning/todos/pending/2026-11-11-notice-mail-locale-customized-bell.md. It is a traced, unrun launch gate for other languages; the pilot is English. No wording/template/subscriber change in this round.

Tests were written first: before implementation, expiry and timestamp assertions failed, rejoin/cron hooks were missing, and a cleanup exception escaped the departure hook. After implementation GroupNoticeCleanupTest passes 17 cases / 37 assertions and NoticeMailDispatchTest passes 6 / 16. Full local platform unit directory: 390 tests / 5,222 assertions pass. Syntax, service YAML and scoped whitespace checks pass. Kernel execution remains the runner's job; two fresh requests (platform-unit, platform-kernel) will name the committed revision in the inbox. The orchestrator owns image rebuild and acceptance rerun; no second independent review was requested.

Job 19 starts with a separate hub-based branch and private audit/plan. Its source edits wait until the Job 18 runner is finished with this checkout, so the requested head remains stable. No Job 19 product edits are included in this commit.

## Kernel fixture follow-up, 2026-11-11

Runtime a650b72e: platform-unit exit 0; platform-kernel exit 2 (263 tests, 5,972 assertions), two abstract-method errors from PHPUnit's entity-interface mock. The fixture is now mock-free: real stored users/groups/memberships and concrete NoticeActivity records through the real entity type manager. A small enabled test module supplies the activity entity and digest fixture schema; enabled advancedqueue supplies its real queue schema. DatabaseQueue creates its own table. The membership-related record is also seeded in the digest table, so deletion must resolve it before the membership disappears. Queue snapshots and delivery/rejoin assertions stay. Production and unit code are unchanged. Concrete class loading, declared schema shape, YAML, PHP syntax and whitespace pass locally; actual entity schema/SQL execution still needs platform-kernel. No local kernel pass is claimed.
