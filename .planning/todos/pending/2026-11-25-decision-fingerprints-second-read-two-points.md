---
created: 2026-11-25
title: Decision fingerprints: two points from the second code read (before the setting goes on anywhere)
area: localnodes_web3 consensus anchoring and receipts (phase 40, plans 40-10 and 40-11); hub branch p40-consensus-record-rebased, code head e1c067ad
source: Codex second pass, fresh sessions on the written reviewer briefs; outputs `lead-handoff/chief/reviews/second-pass-p40-a.md` ("VERDICT: 1 HIGH, 4 MEDIUM, 1 LOW") and `second-pass-p40-b.md` ("VERDICT: 1 HIGH, 2 MEDIUM, 1 LOW")
severity: HIGH (the reviewer's rating, both; from reading, nothing run)
gate: before the fingerprint setting is turned on at any site, and before this work is in a public cut. The setting is off everywhere.
---

1. Decisions closed while publishing was off. Whether a decision's fingerprint is published depends only on the setting at the time cron runs. A decision that closed while the setting was unset or unreadable is published once the earlier start time is restored. The plan chose "publishing can start back in time" on purpose; the review brief promises that a decision closed while off stays unpublished. The two cannot both hold. RULED by the laptop lead, 11-25 night: off means off. A decision that closed while publishing was off is never published later; record when each decision closed and use it.

2. A member's receipt can carry another member's signed answer if the stored data was changed. The stored signed text is not part of the fingerprint and is not checked against its signature before a receipt is given out; the separate checker refuses it only afterwards. It needs someone to change stored rows first. Fix direction (the reviewer's): check each stored signed text against its signature and signer before giving out a receipt; refuse with the same "not found" answer; a test that swaps two stored texts.

Also from these reads, MEDIUM: a decision that never finishes holds up the ones after it; an unreadable record stops the work queued behind it; a held decision that becomes unreadable loses its "kept by this site" line; a log line meant to carry a record id only also carries the request's address, referrer, IP and user id. LOW: some default lines and the guide still use technical words.

These belong with the feature's next unit (a check a member can do in a browser), which the owner asked for before the setting goes on.
