# Phase 51: what a redeployed site gets

A redeploy runs `drush updatedb -y && drush cr`, then the start script's required-modules step (51-RESEARCH §0). Our new module `localnodes_events` is required by `localnodes_platform`, so the step turns it on and its install runs on the old site.

| Item | Fresh site | Redeployed older site | Why |
|---|---|---|---|
| Attendee list and export access rule (51-01, 51-07) | yes | yes | code, plus the permission granted in `localnodes_events_install()` |
| Capacity and export modules on (51-07) | yes | yes | required by `localnodes_events`, turned on by the start script (read back on the walk's existing-site leg) |
| Calendar file from the event (51-02) | yes | yes | code |
| Organizer notice delivered (51-03) | yes | yes | code or our worker script |
| Starting ticks on the event form (51-04) | yes | yes | code (form alter); saved events never change |
| Maker listed beside a co-host (51-04) | yes | yes | `author_as_manager` set by our module's install; older events covered by our preprocess |
| Confirmation mail; Open Social's activity email for it off (51-05) | yes | yes | our module's install edits the template |
| Organizer mail words (51-05) | yes | yes | `NoticeMailTemplates::configure()` runs after any module install |
| Shorter sign-up path (51-06) | yes | yes | code; the welcome mail sentence is code-rendered when an event waits |
| Phone looks, calendar tab row (51-07, 51-08) | yes | phone looks yes; the tab row only if its cause is route code | if the cause is stored block config, older sites keep the missing tab row until recreated: named, not worked around |
| **The site's time zone (51-09)** | yes | **no: keeps its zone (UTC unless set by hand or a demo)** | written only by `localnodes_platform_install()`; the laptop lead recreates a site that needs it |

**A site installed from part of this phase** (for example 51-01 built and deployed before 51-05): `localnodes_events_install()` ran then and does not run again, so later install settings (author as organizer, the confirmation template's email off) do not reach it. Such sites are recreated (pre-launch; every instance is throwaway). The existing-site leg of 51-11 starts from hub main BEFORE this phase, never from a partial build. The plans keep every install setting in the module's first install only where it is safe on its own; nothing is worked around.

No update hook, no start-script config line, no renamed key.
