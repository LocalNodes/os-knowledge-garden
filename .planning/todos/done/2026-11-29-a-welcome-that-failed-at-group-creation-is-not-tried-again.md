priority: P3 | cluster: groups
created: 2026-11-29
title: A group's welcome topic that failed when the group was made is not tried again when the group is saved later
source: the review gate of the meetup set-up (Codex, second pass, review ref 0946b651d). Rating as given by the reviewer: LOW, "unlikely", from reading, no run. The first pass did not raise it.

How it would happen, as the reviewer gave it: an administrator temporarily removes all topic types while reorganising them, and a member makes a group before they are back. The welcome topic cannot be created and the seed throws; the group still saves. Putting the topic types back and saving the group again does not try the welcome again, because the only caller runs when a group is first inserted. The module's test shows recovery only by calling the seeder by hand, which no normal site action does.

Reviewer's fix: queue a failed seed for a later retry, or retry unfinished seeds when a group is updated, keeping the existing checks that stop a second welcome.

Not fixed in the phase: LOW, unlikely. The group works without its welcome.

Done in the join-and-welcome phase: a failed welcome is retried on a later group save, at most three times.
