---
created: 2026-11-26
title: A site says so loudly when the install step that keeps site roles out of groups did not run
area: localnodes_platform (localnodes_platform.install, _localnodes_platform_protect_private_groups(); a status-report line in the module, hook_requirements at runtime)
source: the one-door lane's SiteManagerOutsideGroupTest (Kernel) on branch p44-payment-decision-link at e9734592, a run: 'OK (3 tests, 120 assertions)'; with the install step skipped: 'Tests: 3, Assertions: 120, Failures: 3.' Evidence: the phase 44 folder's evidence/44-sitemanager-outside-group.txt on that branch.
severity: unrated (no reviewer rated it; nothing is open today: the step runs on every fresh install and the test proves its effect)
gate: LAUNCH GATE (laptop lead, 11-26): a second guard before launch.
---

# What the run showed

A site manager who is not a member of a group is refused on the group's fund page and payment pages in a public, a community and a members-only group. In open groups that refusal rests on ONE thing: the platform module's install step that turns the site manager's and content manager's roles inside groups into roles that grant nothing. A members-only group is also refused by its own visibility. If that install step did not run on a site (an interrupted install, a later change to those roles), a site manager outside an open group would reach its fund pages, and nothing would say so.

# What to build (laptop lead's ruling, 11-26)

"A second guard, so a site where that step did not run says so loudly: a status-report line that reads the state back, in the module, not the entrypoint."

- A line on the site's status report that reads the roles back (each site-role group role: not an admin role, no permissions) and shows an error naming what is wrong when they are not as the install step leaves them. In the module (requirements at runtime). No start-script config, no update function for configuration.
- Tests: the line is fine after a fresh install; it turns to an error when a role is given a permission or made an admin role again.
- The existing-site walk reads the same state back (tests/walk/existing.sh reads only the module list today): ordered from the walk worker on 11-26, see the chief's notes.
