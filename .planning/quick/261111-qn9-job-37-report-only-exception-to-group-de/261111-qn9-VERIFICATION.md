---
status: human_needed
---

# Job 37 build verification

2026-11-11. Inline build evidence; not independent Claude review.

- Source identifies reports at the guard/digest boundary using persisted Message bundle content_reported, with current view inappropriate reports permission. No body words or content-read bypass used.
- Required 30-row table failed 11 rows before implementation; all table rows and missing/wrong-message cases pass after it. Both live and digest predicates checked.
- Kernel fixtures now distinguish report vs ordinary with real stored Message references, preserve only eligible report SQL rows and reject bypass-permission ordinary notices. Existing nine-day, rejoin and queue-preservation cases remain.
- No age purge or legacy marker format change. No mail/template, lock, entrypoint, migration or upstream edit.
- PHP syntax and scoped whitespace pass. Full local platform-unit and numeric platform-kernel receipt are pending at commit time and will be posted in the inbox; no local SQL/browser/SMTP pass claimed.

Keep requested source head fixed for platform-kernel. One review round; no unrelated fixes or launch-scale cases added.

Complete local platform-unit result before commit: OK (424 tests, 5302 assertions). Focused cleanup result: OK (48 tests, 101 assertions). Runner kernel still pending.
