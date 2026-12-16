---
created: 2026-11-11
title: Private messages: what "private" can honestly mean, and the small build
area: product
priority: after-first-pilots
---

# Private messages kept private

Tom (11-11): he asked whether we can figure out how to keep private messages private, or whether that is a hefty lift. Source facts are in `.planning/research/OPEN-SOCIAL-UPSTREAM-AUDIT-1111.md`, the direct-messages section.

## Three levels

1. **Private from other members and group organizers.** Already how the module works: only the people in a thread can read it.
2. **Private from site managers and administrators using the site.** Small lift. Give nobody the `administer private messages` permission; keep messages out of search and the assistant's index (they are out today; add a test that keeps them out); leave them out of the site export, or put them in a separate file only the host makes on a written request; notice emails say "X sent you a message" and nothing else (our template already does; prove it and prove the base module's second mail sender is off); settle blocking (stop the sender, not just hide) and what "delete" does. Then the terms can say: "Only the people in a conversation can read it on the site. The company that hosts the site could read it in the database, as with any hosted service." About a week for one lane including the checks.
3. **Private from the host too (end-to-end encryption).** Hefty. Keys live on members' devices, so: lost phone means lost messages unless we build key backup; every new device needs linking; no server search; no email preview ever; group threads need key sharing; and the module would need replacing or deep patching. Weeks of work plus an outside security review, and a worse everyday experience for non-technical members. Not worth building; a group that needs this should use Signal, and we can link to a group's Signal from its page.

## Orchestrator's recommendation

Build level 2, after the first pilots' four small features. Say level 2 plainly in the terms. For a community that runs its own copy, the host is the community itself, so level 2 is as private as it gets. Do not promise "only you two can ever read this".

## Decisions inside the build (recommended)

- Blocking stops the other person sending (the module's `active` mode).
- A member can turn messages off for themselves (a role or a profile switch; check which the module supports).
- Leaving a house does not delete a person's threads; the terms say so.
- Messages are not in the organizer's one-button export.
