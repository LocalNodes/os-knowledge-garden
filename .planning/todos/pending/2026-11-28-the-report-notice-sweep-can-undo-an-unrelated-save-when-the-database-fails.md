---
created: 2026-11-28
title: The report-notice sweep can undo an unrelated save when the database fails
area: moderation
source: Codex, both reads of the built site manager's daily jobs on 63430ebe5 (first read finding 2, second read finding 2). From reading, no run.
severity: LOW, unlikely (the reviewers' rating)
---

A member saving an item or leaving a group, or an organizer saving a group, sets off the sweep of report notices (`localnodes_moderation.module` about line 246, `ReportNotices.php` about line 72). If one of the sweep's database calls throws (a lock timeout, a deadlock), nothing catches it and the member's own save or departure is rolled back; they have to try again. No ordinary data makes it throw.

Fix named by both reads: sweep only the reports the change touches, and retry a passing failure at the transaction's edge. Do not simply catch and go on: that could leave a notice count behind that the person may no longer see.
