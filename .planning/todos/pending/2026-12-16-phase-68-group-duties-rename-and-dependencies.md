---
created: 2026-12-16
title: Phase 68 renames localnodes_duties to group_duties and drops its dependencies on the decisions and set-up modules
area: duties (Phase 68), module layout
source: owner ruling H42 (permanent names, chat question dialog, 2026-12-16); orchestrator decision H43, from `.planning/research/module-map-1216/MODULE-MAP.md` Problem 6
---

**This todo is the hand-off to the Phase 68 lane.** The work happens on the lane's branch `v5-68-duties` (tip `eda9a4577`, tracer plan 68-01 done, 68-02 to 68-12 planned). Nobody edits that branch from outside the lane. The lane folds these changes in at its next clean stop and updates its own plans.

1. **Rename `localnodes_duties` to `group_duties` now, while no site holds its data.** The owner made this the permanent drupal.org name (H42). Change the folder (`html/modules/custom/localnodes_duties/` to `group_duties/`), machine name, `.info.yml`, namespace (`Drupal\group_duties`), routes, services, permissions, entity type ids and config ids. Also change the tests, the recipe or platform line that turns it on, and every 68 plan, CONTEXT and RESEARCH reference. No `localnodes` id, state key or label stays in the module (the module map's layer rule). If it gets Open Social screens of its own, they go in `modules/social_group_duties/` (H42's add-on name).
2. **Drop the dependencies on decisions and set-up (H43).** The branch's `.info.yml` requires `localnodes_consensus:localnodes_consensus` and `localnodes_group_setup:localnodes_group_setup`, for two small helpers:
   - current members: read them from Group itself, not from `RosterManager::currentMembers()`;
   - the member and organiser check: use a group permission (a `group_duties.group.permissions.yml`), not `GroupScope`'s organiser role id from `localnodes_group_setup.settings`;
   - the reward amount: copy the small dollar parser (`Amount`) that 68-RESEARCH planned to reuse from consensus.
   After this, `group_duties` depends only on Group and Open Social.
3. **Move "Our milestones" to the platform (H43).** The block reads events, decisions and duties together (68-CONTEXT D-17), so it is glue and lives in `localnodes_platform`, not in `group_duties`. Where the block's wording names the first event, write "first event held", not "first meetup held". The v5 roadmap and RECOG-01 changed that wording on 2026-12-16, because a co-op's events are not all meetups.
4. **Moved sites:** check that a site moved to the new image ends up with `group_duties` on and `localnodes_duties` gone. Read the module list back on the existing-site leg; a fresh install passing proves nothing for a redeploy.

**Members-only groups.** On the branch, duty access follows the group's own view access (`$group->access('view')`, plans 68-01 and 68-02) and does not use the platform's `MembersOnlyScope`. Keep it that way. If a members-only rule is ever needed, take it from the new scope module (todo `2026-12-16-members-only-scope-own-module.md`) in a `social_group_duties` add-on, never from the platform.

A "stands alone" test, installing `group_duties` with only Group and Open Social and opening a group's duties page, proves item 2.
