---
created: 2026-11-26
title: Other group lookups should check the visitor's access to the group, as the group header blocks now do
area: html/modules/contrib/group, html/profiles/contrib/social (patches/)
source: Codex second read of the header-blocks patch, first-decision cut, 11-26 (from reading; not run)
severity: unrated by the reviewer ("disclosure is unverified"); kept unrated until a run shows or disproves it
gate: none for this cut; read by a run before the first site with members-only groups opens to the public
---

The first-decision cut patched Open Social's current-group provider so the group header and card check that the visitor may view the group (patches/social-group-header-blocks-check-access.patch; private report with the owner). The second read found three other places that take a group without that check. Each should be run first, as the header case was, then patched the same way if it shows anything:

1. The Group module's route context (`GroupRouteContextTrait::getGroupFromRoute()`, the branch for the Views AJAX route). Open Social's `CurrentGroupService` and the post block use it.
2. `social_group.module` around line 1384: a submitted group choice is loaded without a view check.
3. `SocialGroupSelectorWidget` around line 314: the same, when working out the visibility options.

Details of how each is reached stay out of the repository; ask the chief for the review file.

## Run on 11-26 (first-decision lane; results with the owner's private reports, not in the repository)

- Place 1: run. Shows nothing to a signed-out visitor or a signed-in person outside the group. Nothing to patch on this evidence.
- Place 2: run. Shows nothing by itself.
- Place 3: run. The group choice on a content form should check the visitor's access to the group. Being patched for the next cut (laptop lead, 11-26), with a private draft issue for upstream.
