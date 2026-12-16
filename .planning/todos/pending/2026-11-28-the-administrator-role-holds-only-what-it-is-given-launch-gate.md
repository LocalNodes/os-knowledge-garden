# LAUNCH GATE: the administrator role holds only the permissions it is given by name, and none that read members-only content or members' private details

Rating: HIGH from a reviewer (Gemini), a privacy finding, from reading, no run. Kept at its rating.
The rule: the site's administrator role is a fixed list of what it may do; a permission nobody named is not granted, and no permission on the list reads event sign-up lists, reports, private messages, media, hidden emails or fund settings of a members-only group the administrator is not in.
Who reaches it: only a person with the administrator role. A site manager, a content manager, an ordinary member, a signed-out visitor: none of them. So under the rule of 2026-11-28 (findings only site-wide staff can reach are launch-gate items) it blocks no pilot cut or release.
Where: the platform module's install step that narrows the administrator role (published, on sites). The fixed list was built as the allow-list cut, which stays parked for the pilot.
Before launch: the fixed list, read against each permission the review names, tests for each, two reads. Related: 2026-11-26-administrator-views-ui-reads-members-only-content.md (same cause, one permission) and 2026-11-26-a-redeploy-can-change-a-live-sites-administrator-role-launch-gate.md.
The review: lead-handoff/chief/reviews/site-release-1126c-a9e25648d-part2of3-gemini.md (HIGH 1).

Added 2026-11-28, later the same day: the owner took the fixed list out of parking; it goes out as its own cut. The rule above is the wanted rule, not yet what the built list does: four things a review named are still on it, listed in 2026-11-28-four-things-the-administrators-fixed-list-still-gives-launch-gate.md. They stay launch-gate items; nothing new is built for them now.
