---
created: 2026-11-12
area: privacy
gate: pilot (before a hidden group is offered to a pilot house)
---

# A hidden group's name shows to a non-member on one of its community-visible pages

**Reported by the 22.2 lane, 2026-11-12 (about 06:50 MST), while fixing shared pages.** On the lane's dev site, with a throwaway hidden group and one page in it set to "community" visibility: a signed-in non-member who opens that page sees Open Social's "Join group" popup, which shows the hidden group's title and a link to its stream (`/group/N/stream`). The lane's own shared-pages label hides the group's name in assistant answers; this is Open Social's ordinary page, outside that change.

**Why it matters:** the founder's rule (11-12) is privacy as a first-class feature: close the path, do not disclose it. A hidden group's name is itself private.

**Not yet verified by anyone but the lane.** The lane's exact steps and what it saw are owed in its SHARED PAGES FIX 1 entry.

**Options, cheapest first:**
1. A page inside a hidden group cannot be set to "community" or "public" visibility (the form removes the choices; existing ones are listed for the organizer).
2. Keep the choice, and remove the group's title and link from the popup and any breadcrumb for non-members.

Recommendation: option 1 for pilots. Nothing a hidden group holds is shared outside it, which matches the shared-pages ruling of the same day.
