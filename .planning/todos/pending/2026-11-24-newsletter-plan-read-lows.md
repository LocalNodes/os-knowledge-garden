---
created: 2026-11-24
source: 22.2-27 plan read, Gemini (agy) on e2dbad58, `.chief-reviews/p222-p25-backlog-e2dbad58-antigravity.md`
area: newsletter (localnodes_platform)
severity: LOW
---

# Newsletter step 1: two LOW findings from the plan read (below the bar, H3)

1. The stop route's `uid: '\d+'` allows 0 (the anonymous row). A valid HMAC for uid 0 is not expected to exist, but reject `uid <= 0` and require an authenticated account before acting.
2. `NewsletterQueueWorker::processItem()` copies `UserMailQueueProcessor.php:140-142`, which calls `bundle()` on a possibly deleted queue-storage entity. Check `instanceof QueueStorageEntity && bundle() === 'email'` first.

Also from the plan: add one-click stop to the group and event-manager sends later (newsletter context D7), and check on the first real send that Resend's DKIM signature covers `List-Unsubscribe` and `List-Unsubscribe-Post`.
