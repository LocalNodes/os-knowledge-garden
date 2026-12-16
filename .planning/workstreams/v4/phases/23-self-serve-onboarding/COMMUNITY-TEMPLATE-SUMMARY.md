---
phase: 23-self-serve-onboarding
plan: COMMUNITY-TEMPLATE
status: partial
completed: 2026-11-24
mode: part 1 done in substance before this lane; part 2 belongs to the group-templates work
---

# Community template summary

The plan was "plan only, not ruled". Its part 1 ("can be built before 25.3 lands") is built on main; its part 2 waits for group templates and is not this lane's.

## Part 1, built

- **Schema and files:** four templates in `localnodes_platform/config/install/` (`housing_coop`, `single_house`, `market`, `neighbourhood_association`): the plan's three, with market and neighbourhood split as the plan said they might be.
- **Starting groups:** `OrganizerCommands::communityTemplate()` (`OrganizerCommands.php:367`), tested by `StartingGroupsTest` (kernel).
- **Manifest field and workflow check:** 23.1-01 (fresh3) and 23.1-02 (sign-up app); see their summaries.
- **Sign-up question:** not built as a form field. The kind travels on the invite (`add-pilot.mjs --template`), which is what invited pilots need. Register U11 places "community recipes and setup wizards … inside the site, after it is live … not in sign-up", so no public form field was added.

## Part 2, not this lane

"Add a house" and the other add-more links, and the first-visit checklist choice, depend on group templates (Phase 25.3) and on the architecture lane's group-kinds work (owner, 11-23: design for every kind of group). Left to those lanes.

## Ruling status

Searched the register on 2026-11-24 for "community template": no row rules the shape. U8 ("Templates give sane, editable defaults on one gentle screen, with an advanced path for power users") and U11 are the nearest and are followed.
