# Notice mail: a passing error loses a digest row for good

Recorded 2026-11-13 at the merge of `fix/notice-send-access` (hub `d72288a9`). Launch list, not a pilot blocker.

`GroupNoticeCleanup::delivery()` returns DROP from `catch (\Throwable)`, and the digest callers then discard the stored row. A temporary error (database, cache) during the access check therefore drops a notice the person was entitled to. It fails closed: nothing is sent to someone who may not see the content (confirmed by the outside read, `~/orch/j78-hydrogen.md`).

A few-line "keep the row" branch does not work: upstream cron (`activity_send_email.module:75-83`) deletes digest rows when it creates queue items, before our worker runs, so the queued payload is the only copy. A real fix needs retry of the queue item and handling of a digest with some rows failed.

Also still open from the same topic: the open-group leaver and the deleted-user or deleted-group marker leftovers.

Source notes: `.planning/module-work/job78-fix1-after-poll/SOURCE-FINDINGS.md` in the sol1 checkout.
