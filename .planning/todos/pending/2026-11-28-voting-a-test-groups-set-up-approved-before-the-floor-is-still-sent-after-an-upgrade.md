---
created: 2026-11-28
title: A test group's set-up approved with a short safety check is checked against the floor before it is sent
area: safe_governance, src/Plugin/Validation/Constraint/SafetyCheckLengthConstraintValidator.php:82, src/Service/SetupRunner.php:374 and :391
source: Codex, first read of the voting module's side of the fee service's fixes (11-28). Review log: lead-handoff/chief/reviews/voting-site-side-28dc4bc/
severity: LOW (the reviewer's rating; path rated unlikely)
gate: none
---

The 30-minute floor for a test group's safety check is checked when the voting record is saved, not before an already approved set-up is sent. A test group whose set-up was approved with a shorter check before this release, and not yet sent, is still sent after the upgrade; the save after the send is then refused, so that group's set-up is stuck with a module under the floor. It can happen only on a site moved to the new release in place while a test group sits between approval and send. The reviewer found no payment loss through it.

Fix, later: check the real length against the floor before a set-up is sent, and rebuild an unfinished group's prepared set-up and approvals when its length is corrected; a test for an earlier approved set-up across the change. Also not covered by tests, named by the reviewer: a floor refusal through the background save; the wait's clean-up when the answer appears on the public record by another route.
