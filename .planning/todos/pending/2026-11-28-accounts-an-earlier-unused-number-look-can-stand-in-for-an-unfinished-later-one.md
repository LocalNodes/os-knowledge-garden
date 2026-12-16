---
created: 2026-11-28
title: A payment's page can say "No money moved" from an earlier look when a later look cannot finish
area: safe_smart_accounts, the payment page's look at the fund's number
source: the accounts module's last fix round (11-28), branch late-first-look-reads-the-fund-number on the hub, head 94e643c; the last confirming read. Evidence as the reviewer gave it: run and reading.
severity: HIGH (the second-pass read over the whole release, under the money exception: "probably infrequent on a small pilot, but a member could trust that message and approve a new payment"; evidence: an in-memory probe). The last confirming read rated the same path MEDIUM ("unlikely on a pilot of a few dozen people"; "these methods do not themselves send a duplicate payment"). Two reviewers differ; the higher stands.
gate: stops the tag request for this release (the second pass, 11-28); the choice to ship with it named or to hold is with the laptop lead and the owner
status: CLOSED in accounts 1.0.0-alpha13 (e95fff4): the page says no money moved only for a payment the fund ran and whose call failed (its own failure event), so an earlier unused-number look can no longer stand in for it. It was item A of the next round's brief; both reads of 5528b26 left only the old-records HIGH open (worktree p441-setup-leak-run `.chief-reviews/unproven-failure-r2-codex-*.md`).
---

What happens: a send reverts; the site reads the payment's number as unused and notes the failure as looked at. The owner later sends the same payment from somewhere else and it pays. Someone opens its page while the site cannot reach the network: the new look cannot finish, the old note stands, and the page says "No money moved" until a later open that can read.

To build, as the reviewer says: keep "unused when looked" apart from "taken by another payment"; after an unused-only look, an unfinished new look shows the waiting line. Test: revert, unused look, paid from elsewhere, the fund unreadable, the page and the list badge.
