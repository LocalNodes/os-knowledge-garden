---
created: 2026-11-28
title: An organizer's mail to an event's sign-ups reaches only people who may still see the event when it is sent
area: localnodes_events (the mail an organizer sends to an event's sign-ups; the mail queue)
source: Codex, first pass on the events lane's former-member change, finding 1 (lead-handoff/build-events/former-member-A-1128/ and the lane's .chief-reviews/former-member-A-codex-pass1.md). The finding asked for a check "before enqueueing and sending"; the first half is built on that branch (with its test), this is the second half
severity: HIGH as the reviewer rated the whole finding ("HIGH — Attendee bulk mail can still disclose private event updates after departure."); no reviewer rated this half alone and neither confirm read raised it again. The lane's own reading, not a rating: unlikely, the window is the time until the next cron pass
gate: launch gate: exists only inside a members-only or secret group (from reading); settled before real communities rely on members-only groups
---

An organizer selects an event's sign-ups and sends them a mail. Each recipient who may see the event at that moment is put on the mail queue; the mail goes out on a later cron pass, and the sending does not ask again. So a person who leaves a members-only group, or is removed from it, between the queueing and that cron pass still receives the organizer's mail about the event, with the subject and text the organizer wrote. The same window holds for anyone who loses sight of the event for another reason before the mail is sent, such as the event being unpublished. In an open group nothing changes for a person who left, because the event stays visible to them.

From reading; not shown by a run. The stock mail to sign-ups is on the published sites, so the window is there today.

Fix, later: keep the event's id with each queued mail and check, just before sending, that the recipient may still see the event; skip the mail if not; with a test of a departure after the queueing.
