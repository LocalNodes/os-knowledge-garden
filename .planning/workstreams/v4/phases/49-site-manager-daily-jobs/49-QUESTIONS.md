# Phase 49: questions for the laptop lead (through the chief)

**Answered 2026-11-26 (laptop lead, through the chief):** the recommendation on Q1, Q2, Q4, Q5, Q6, Q7 and Q8. On Q3: (b), drawn first, by the canvas rule of 11-26. The plans follow these answers.

Each has a recommendation; the plans are written to it, so a "yes" needs no change and any other answer changes the plan named.

**Q1. A site manager who is a plain member of a members-only group: may they remove other people's items there?**
- (a) No. Inside a members-only scope only the owner and the group's organizers edit or remove; a site role adds nothing, member or not. **Recommended**: one rule, it matches "the organizer moderates", and a site role never becomes a way into a private group's content.
- (b) Yes, because they are a member and can already read it.
Plan affected: 49-02 Task 2 (the item-level refusal).

**Answer (laptop lead, 11-26): (a), as recommended.**

**Q2. The organizer's Reports page: in every group, or only in members-only groups?**
- (a) Every group: an organizer sees the open reports on items in their own group. Reports on items in an open group still go to the site managers' list and notices as ruled; the organizer's page only adds a view of them. **Recommended**: one page, and organizers already remove anything in their group.
- (b) Only members-only groups, so a report in an open group has one place.
Plan affected: 49-04.

**Answer (laptop lead, 11-26): (a), as recommended.**

**Q3. The organizer's Reports page has no approved screen and no Open Social screen to copy.**
- (a) Build it in the layout of the site's reports list placed as a group tab (the neighbouring page of the same kind is the group's Members tab), screenshot it beside the site list and the Members tab, and the owner sees it with the other screens before the build ships. **Recommended**: the build may start (brief), and the owner looks once at real screens rather than a drawing and then the build.
- (b) A drawn mock first for the owner; 49-04 waits for his yes.
Plan affected: 49-04, 49-CANVAS-MAP N4.

**Answer (laptop lead, 11-26): (b), drawn first, by the canvas rule.** The organizer's Reports tab (and the other new screens drawn with it) is drawn first; the build of those pages waits for the owner's look; the permission and access parts do not wait. The drawing: `site-manager-jobs-canvas-1126/` in this folder.

**Q4. "Remove" on a report: delete, or hide?**
- (a) Delete, as Open Social's report list does; the reporter's report goes with it. **Recommended**: it is what the stock screens do and nothing new is built.
- (b) Unpublish (hide), so it can be put back. Needs new actions and words.
Plan affected: 49-03, 49-04, 49-05.

**Answer (laptop lead, 11-26): (a), as recommended.**

**Q5. Closed-but-listed groups.** The brief's default: they count as members-only unless the register says otherwise, and the register has no row. The plan follows that default wherever the group's items are for its members: a closed or secret group type, a flexible group whose visibility is "members" (the walk's "Walk Closed Circle" is this shape: visibility members, items for members only, join by adding), and any item marked for group members only, in any group, listed or not (D-01). One shape is left: a group listed to the community, which people must ask or be invited to join, holding an item whose own visibility is "community" or "public", so every signed-in member of the site already reads it.
- (a) Treat that item as outside members-only groups: the site manager may remove what every member can read. **Recommended**, and how the plans are written: it is the code's existing privacy rule, so one rule serves privacy and moderation.
- (b) Treat it as members-only too (the brief's default read strictly): the site manager can read it, like every member, but cannot remove it or see its reports; the organizer moderates. Cost: a second rule for moderation only, and a report on a page every member reads reaches only the organizer.

**Answer (laptop lead, 11-26): (a), as recommended.**

**Q6. Organizer notices.** A report on an item in a members-only group sends a notice to that group's organizers. Open Social's email for it is offered only to accounts that hold the site permission "view inappropriate reports", which organizers do not. Should organizers also get it by email?
- (a) Yes, as the site managers do, with the same email settings choice. **Recommended**: a host must be able to act on a report (todo's words).
- (b) Notice on the site only.
Plan affected: 49-04 Task 3 (the email settings choice for organizers, review finding 9).

**Answer (laptop lead, 11-26): (a), as recommended.**

**Q7. Two limits of "the organizer moderates" (no change planned; for the laptop lead to know).**
- The only organizer of a members-only group is the person whose item is reported: the report goes to them alone, and they can close it.
- A members-only group with no active organizer: a report there reaches nobody (the site manager sees nothing, by G17).
Both stay until the launch-gate todo (the site manager acting on a report unseen). Recommendation: accept for the pilot and name both in the hand-over.

**Answer (laptop lead, 11-26): accepted for the pilot, as recommended; both limits are named in the hand-over.**

**Q8. Does the administrator role keep "administer views" (Views UI) under G15's allow list?**
With it, an administrator can build a view with SQL rewriting turned off and read any content, members-only groups included, and can copy the reports view (both Codex passes, HIGH). This is true today with or without phase 49, and the list is the administrator-role lane's.
- (a) Withhold it from every site role; user 1 only. **Recommended**: it closes the access path (G1, G2), and G15 already fails closed.
- (b) Keep it, and accept that the administrator can read everything through Views.
Phase 49 reaches no cut until G15's list is built with this answered (D-09).

**Answer (laptop lead, 11-26): (a), as recommended.**

