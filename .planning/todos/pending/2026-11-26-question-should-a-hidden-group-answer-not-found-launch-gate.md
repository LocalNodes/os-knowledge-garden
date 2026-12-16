---
created: 2026-11-26
title: Question: should a group nobody may find answer "not found" to people who are not its members?
area: group pages (Open Social and the Group module; ours only through a patch)
source: the laptop lead, 11-26; shown by a run on a local build of the 11-26 cut (detail with the owner's private reports, not in the repository)
severity: unrated (a question, not a finding; no reviewer has rated it)
gate: LAUNCH GATE QUESTION: to be answered before the first site with members-only groups opens to the public. No work for now.
---

Today a members-only group's pages answer "Access denied" to a signed-in person who is not a member, and send a signed-out visitor to sign in, where a number that belongs to no group answers "Page not found". The group's name is not shown; the groups list and search show nothing of it.

The question for the owner, through the laptop lead: should such a group answer "Page not found" to everyone who is not a member?

Related, already ordered for the next cut: the group choice on a content form checks the visitor's access to the group.

Answered 2026-11-28 by the owner, through the laptop lead: yes. A group nobody may find answers "Page not found", not "Access denied", to everyone who is not a member. Grade: pilot todo (no longer only a launch-gate question). If the change is small it rides in the next cut after a Codex read; it touches Open Social's or the Group module's pages, so it goes in as a patch with a draft issue. With it: a members-only group shows no public item for the pilot; its communication stays inside the group. Not yet given to a lane.

2026-11-28: the owner answered yes ("not found", not "access denied"). Under the same day's rule that the pilot is for groups that work in the open, the change stays at the launch gate; no work for now.
