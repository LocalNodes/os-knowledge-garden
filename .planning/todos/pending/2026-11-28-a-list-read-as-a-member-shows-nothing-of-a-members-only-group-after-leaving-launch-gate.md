---
created: 2026-11-28
title: After someone leaves a members-only group, a list they read while a member shows nothing of that group
area: lists of pages and events (a person's stream, a profile's topics, topic and event lists); the end of a membership
source: Codex, two fresh confirm reads of the events lane's former-member change on 2026-11-28 (both rate it; from reading, plus one reviewer's in-memory check; not run on a site). Review files: lead-handoff/build-events/former-member-A-1128/ and the lane's .chief-reviews/former-member-A-confirm-a.md and -b.md
severity: HIGH, private data (the reviewers' rating, both reads; from reading; not shown by a run of the exact sequence on 2026-11-28)
gate: launch gate: exists only inside a members-only or secret group; settled before real communities rely on members-only groups
---

After someone leaves or is removed from a members-only group, a list they read while a member (their stream's upcoming events, a profile's topics, topic lists) can show that group's pages again from the list's kept results, because ending a membership clears nothing those kept results carry. It applies to any ordinary member who leaves, not only to a page's author, so it is wider than the former-member change it was found beside and is not caused by that change.

Not shown by a run. On 2026-11-28 a test of the exact sequence was written for the three lists (hub branch `events-list-after-leaving-test`, head `1afb4b262`, not merged, tests only): a signed-in person reads the list twice as a member and is shown the group's page or event, leaves by the form or is removed by an organizer, and reads the same list again, with nothing emptied between the reads, as an installed site serves it; a person who was never a member is the control. Result: `OK (6 tests, 153 assertions)`: the group's page or event is absent after leaving and after removal on all three lists. In that run the list's results were made again on every last read, and the dynamic page cache answered none of the reads ("UNCACHEABLE (poor cacheability)"). An earlier set of rows, which empties the page and render caches before each read so the list itself must answer, reads `Tests: 6, Assertions: 196, Failures: 2.`: the two topic lists pass; the two failures are the stream's upcoming-events rows stopping at the test's own check, because that list's query carries the current time and its kept results are not reused a second later.

Still open: a read of the stream's upcoming events in the same second as a removal (an earlier, errored try noted a kept entry answering there; whether the event was shown was not checked); lists other than these three; search. The reviewers' rating stands as given.

Fix, later: clear the kept page and post lists when a membership ends (a written patch, not applied, is on hub branch `events-list-cache-cleared-when-membership-ends`, head `5284f9e0b`, and at lead-handoff/build-events/former-member-A-1128/list-cache-invalidation-not-applied.patch), with a test on those lists for an ordinary member: read the list, leave, read it again.
