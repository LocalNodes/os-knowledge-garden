---
created: 2026-11-28
title: Sign-up notices follow the rule for who is coming (launch gate)
area: events in members-only groups; the notifications list
source: Codex twice on the who-is-coming fix (lane events, worktree build-events-for-the-pilot, .chief-reviews/who-is-coming-codex-pass1.md and -pass2.md); then shown by a run on a local install of public main ec3b98d7d (lead-handoff/build-events/who-is-coming-fix-1128/published-ec3b98d7/)
severity: HIGH, privacy (the reviewer's rating, both reads); shown by a run.
gate: LAUNCH GATE since 2026-11-28: it exists only inside a members-only group, the pilot is for groups that work in the open; it blocks no cut. Work on it was already in progress when the rule came, so the events lane finishes it inside its bound (built to green from its failing test, two reads, one fix round at most); it is released only on the owner's choice. Before the first site with members-only groups opens to the public.
---

The rule: who is coming to a members-only group's event is for current members.

Not kept today in one place: the notices of who signed up, which an event's organizer received while a member, stay in their notifications list after they leave or are removed, each naming a person.

Closed by giving a former member on that event what any non-member gets (not built: its failing test is parked on hub branch events-former-member-sees-what-a-non-member-sees; state in lead-handoff/build-events/former-author-parked-1128.md) together with the notifications-list change built with the sign-up notice work (unreleased).
