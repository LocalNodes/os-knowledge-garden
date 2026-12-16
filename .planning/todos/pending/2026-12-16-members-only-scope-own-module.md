---
created: 2026-12-16
title: Move MembersOnlyScope and the private-group access rule out of the platform into their own small Open Social add-on module
area: privacy, module layout (localnodes_platform, group_agreements, moderation, events)
source: orchestrator decision H45 (rulings register), from `.planning/research/module-map-1216/MODULE-MAP.md` Problem 7
---

`MembersOnlyScope` (`html/modules/custom/localnodes_platform/src/Access/MembersOnlyScope.php`, about 195 lines) is the one rule for "inside a members-only group": closed or secret groups, flexible groups with "members" visibility, and items marked for the group only. It is a pure Open Social rule, yet it lives in the platform. Other modules reach back into the platform for it, and some of those reaches form loops: the platform requires the module, and the module calls the platform without declaring it.

Users on hub main (2026-12-16, non-test code):
- `group_agreements`: `src/Access/GroupRulesScope.php`, `src/EventSubscriber/HiddenGroupNotFoundSubscriber.php` (requires the platform only for this rule);
- `localnodes_moderation`: `localnodes_moderation.module`, `src/Access/OpenGroupRemovalCalculator.php`, `src/Report/ReportListFilter.php`, `src/Report/ReportScope.php` (a loop);
- `localnodes_events`: `src/Access/AttendeeListAccess.php`, which also calls the platform's `_localnodes_platform_private_house_access()` (a loop);
- the platform itself: `localnodes_platform.module`, `src/Mail/GroupNoticeCleanup.php`.

Do:
- Create one small Open Social add-on module, flat under `html/modules/custom/`, holding `MembersOnlyScope` and the private-group access rule. Name it by the module map's rules: an Open Social add-on, `social_` prefix, no LocalNodes words.
- The platform requires it. `group_agreements`, `localnodes_moderation` and `localnodes_events` declare it and stop naming the platform for this rule. `group_decisions` (Phase 64) uses it through its `social_group_decisions` add-on, not through the platform. `group_duties` (Phase 68) follows Group's own view access on its branch and does not use the rule; if it ever needs it, its add-on takes it, never the general module.
- Change the namespace and service id in every user listed above, and in their tests.
- Behaviour does not change: the existing members-only and private-house tests stay green unchanged, apart from the class names they import.
- A moved site gets the new module through `turn_on_required_modules()`. Check it on the existing-site leg: read the module list back, and open a members-only group's pages signed in as a member and as a non-member.

Worth doing before the next feature leans on the rule (Phase 64's decisions are the next). The importer's use of the platform's `SiteGuide` is the same kind of loop; the module map's fix for it passes `SiteGuide` to the importer through configuration. It can ride in the same piece or follow it.
