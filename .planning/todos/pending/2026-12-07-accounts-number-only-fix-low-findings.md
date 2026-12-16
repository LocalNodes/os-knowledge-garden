priority: P3 | cluster: accounts
created: 2026-12-07
title: Accounts number-only fix: LOW findings left for hardening
area: safe_smart_accounts f21b3a2672fcaa9abebdec88f29d4fae35fb7863 (private fee-release-accounts)
source: Gemini reads of af76ea3..42def47 and af76ea3..f21b3a2 (.chief-reviews/fee-release/number-only-fix-gemini.md, -r3-gemini.md). From reading only, unverified; no run.

- LOW, unlikely (round 1 rated it MEDIUM, unlikely): a community retry of a proven revert whose outcome is unknown is held while the payment stays failed. Cron then drops the hold without telling anyone, and a sibling at the same number isn't blocked. The fund's number bounds the harm to a fee. Fix: move the payment to pending with no hash, and drop its revert record, before holding.
- LOW, unlikely: a noted send that is later mined in a block not yet safe keeps its note until its page is opened after the block is safe. Fix: drop the note when a receipt for that send is read.
- LOW, unlikely: re-posting the stored hash of a settled failed payment during an outage flips it to pending until the next look. Fix: an unreadable answer never undoes a settled failure.
- LOW: the refusal for a run that failed says "we couldn't confirm what happened". It could say "this payment failed when it was sent, so no money moved; propose it again".
