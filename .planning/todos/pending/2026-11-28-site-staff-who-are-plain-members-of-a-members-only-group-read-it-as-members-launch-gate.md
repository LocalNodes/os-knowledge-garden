---
created: 2026-11-28
title: Site staff who are plain members of a members-only group read it as members do
area: moderation; privacy (G1, G2)
gate: launch
source: Codex, second read of the built site manager's daily jobs on 63430ebe5 (`.chief-reviews/49-build-codex-second-pass.md`, finding 1). From reading, no run.
severity: HIGH (the reviewer's rating, kept; private data keeps its rating)
---

# Site staff who are plain members of a members-only group read it as members do

**Label.** From reading the code only; no run. The only person it concerns holds a site-wide staff role (site manager or administrator) and was also added to the group as a plain member.

**What the reviewer found.** `localnodes_platform.module` (about line 326) answers neutral for `view`, so a site manager or administrator whom an organizer added as a plain member opens other members' topics, events, posts and replies in that group, as any member does. The same holds for items set for group members only in a group anyone can read. Editing and removing stay refused for them.

**Why it stands as built.** The plans keep membership reading on purpose: a person in a group reads what the group's members read, whatever site role they hold. The review brief said more than the plans ("neither site role can read ... whether or not the person is a plain member"), and the reviewer rated against the brief.

**What would close it, if the rule is to be the stronger one.** Refuse viewing for a site role inside a members-only scope unless the person owns the item or is an organizer of the group; add page assertions for the site manager and the administrator who are plain members (`SiteManagerRemovalTest.php`, about line 90, checks the refusal only for staff outside the group).

**Why it waits.** Staff role only, and it exists only inside a members-only scope.
