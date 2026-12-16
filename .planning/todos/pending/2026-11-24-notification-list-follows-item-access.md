---
title: The notification list still lists a notice whose item the recipient may no longer view
created: 2026-11-24
area: notifications
gate: pilot
---

# The notification list still lists a notice whose item the recipient may no longer view

The rule for a notice's own page (branch `notifications-second-recipient`, `978a7528`): a recipient opens it only while they may still view the item it is about. The list in the notification centre does not follow that rule yet. Shown by a kernel probe run on 2026-11-24 (not committed): a member who left a group still has the topic notice and the event invitation listed on the list's page and block displays. This was so before the page rule and is not made worse by it.

Why it was not done with the page rule (laptop lead: the page rule ships first if the list is not cheap): the list is one SQL filter over activities about many kinds of item (topic, comment, post, invitation, event enrollment, vote). A view check per item cannot be put into that query cheaply.

Do: make the list drop a notice when its recipient may no longer view its item (the same rule and the same one mapping: an event invitation asks the event). Failing first: the probe above as a committed test. Options to weigh: a per-row check after the query with the pager corrected, or removing a member's notices about a group's items when they leave it. Privacy work: both reviewers.

The same item question applies to the list (round on `notifications-joined`, 2026-11-24): for a mention, a like, a report, a group's content record and an event enrollment, ask the item the record points at, not the record.

Scope for the pilot-gate work (laptop lead, 2026-11-24), the fix has to cover both:

- The case that matters most is a member removed by an organiser for safety: the owner's limit of 2026-11-12 lets the organiser close that person's reading, and the list is part of that reading.
- The title in a listed line is rendered when the list is viewed, so an item renamed after the person left shows its new title.

Why pilot and not the cut: the list shows such a person only notices sent to them while they were a member, no item content, and nothing new arrives after they leave; the cut only narrows what was there before.
