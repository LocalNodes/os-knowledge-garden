---
created: 2026-11-28
title: A person an organizer adds to an event gets the bell notice but no mail
area: events, sign-up notices
source: Codex on the sign-up notice work (lead-handoff/chief/reviews/events-51-03-*.md); shown by a run on the lane's branch and on public main 7c05a750 (red test: lead-handoff/build-events/51-03-person-added-test.diff)
severity: MEDIUM (the reviewer's rating)
---

When an organizer adds a person to an event, that person sees the notice on the site but gets no mail about it, because the step that sends the mail asks whether the person may view the sign-up record, and they may not.

Its own small plan later: our own mail step in place of the stock one, planned against the patch rule. Not by widening who may view a sign-up record.
