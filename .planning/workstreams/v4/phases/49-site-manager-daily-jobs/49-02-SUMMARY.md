# 49-02 summary: who may remove whose item, and who edits site pages

Built as a job card on 28 November (before builds went through GSD's execute step).

## Run (red first, on hub main 42e728e05 with the test only: commit 04c306f8d)

- `SiteManagerRemovalTest` (kernel): "Tests: 33, Assertions: 1451, Failures: 24." (`evidence/red-0202.txt`). Red: every cell where the site manager removes a topic, event, post, photo or reply outside members-only groups; the site manager editing a site page; the site manager's list.
- Also red there, and so wrong on main that day: the administrator as a plain member removed another person's post or photo inside a members-only group ("post in members", "photo in members", "post in group_only", "photo in group_only").
- Green already (kept as guards): no site role removes or edits inside a members-only group it is not in; a member keeps their own reply there.

## Run (green, on 751122104)

- `SiteManagerRemovalTest`: "OK (33 tests, 1610 assertions)" (`evidence/g1.txt`).
- `SiteManagerDailyJobsTest` (page requests on a real install): "OK (1 test, 82 assertions)" on 51b0d4560.
- The platform's own guards after the change: `MembersOnlyScopeTest|SiteRolesOutsideMembersOnlyGroupTest|AdministratorAllowListTest` were "OK (24 tests, 1185 assertions)" on the base before the change; the allow-list and notice tests "OK (41 tests, 1879 assertions)" on 51b0d4560. The whole privacy filter on the final head is quoted in the hand-over.

## What was built

- A new module, `localnodes_platform/modules/localnodes_moderation`, required by the platform (so a redeployed site turns it on). It requires Open Social's reporting module, Group and Flag.
- The permission "Remove items outside members-only groups". Its holder removes topics and events in groups that are not members-only through a Group permission calculator (`OpenGroupRemovalCalculator`: one item per such group, nothing for a members-only group, nothing at all if the platform's members-only class is missing), and replies through a delete-only access hook. The site manager does not get "delete all comments": it would also let them edit other people's replies.
- The site manager's list gains: delete any topic content, delete any event content, delete any post entities, edit any page content, edit any landing_page content, and the new permission. The module's install grants what exists of them; the platform's prune keeps them.
- The platform's access rule (`_localnodes_platform_private_house_access()`) asks the one members-only class (`MembersOnlyScope`, already on main) and refuses, inside a members-only scope, a change to someone else's item by an account whose only way there is a site role. For a reply the place comes from its parent; the owner and the authority are the reply's own.
- README of the module, in plain words.

## Differs from the plan's words

- The table is one kernel test with a data set for each kind and place (33 cases) and holds the organizer's row for every kind, so there is no separate `OrganizerRemovalTest`.
- The two install orders (fresh install; a site that already runs, with the module turned on later) are not a kernel test. They are proven where they really happen: every page test installs the site as the start script does and reads the roles back (`SiteManagerDailyJobsTest`), and the walk's existing-site leg (49-05) moves a site from hub main to this branch's image and reads the module list and the permissions back.
- `PrivateHouseQuerySubscriber` was left as main has it; only the access function was switched to the shared class.

## Open for the hand-over

- A site manager who is a plain member and a co-host of an event inside a members-only group cannot edit that event (the refusal applies to anyone whose site role would reach the item). The only actor is a holder of a site-wide staff role, so it is a launch-gate todo text for the chief and blocks nothing.
- The platform, consensus, import and AI indexing suites that call the platform's prune run once on the final head; totals are quoted in the hand-over.

## What a redeployed site gets

Everything: the module is the platform's requirement, its install grants the permissions, and the rule is code. No update function and no start-script line.

## Commits

04c306f8d (the table, red), 751122104 (the build), 51b0d4560 (the page test green).
