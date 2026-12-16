---
title: An empty secret row left by an interrupted first provisioning needs the owner's hand (or a new site)
created: 2026-11-25
area: ci
gate: none before launch (sites are throwaway); before the first real site, decide whether it needs a route
---

# An interrupted first provisioning is not resumed

The rule (laptop lead, 2026-11-25): A secret name is written only by the run that creates its row; an existing row is never replaced or deleted by a workflow, whatever it reads as. The rows of a new site are created with the site, so this means the run that creates the site.

So a sign-up retry (attempt 2, reusing its own app) never writes a key or password. Where the first attempt stopped before a secret was written, that name still reads empty or at its compose default, and the retry stops before its first write with "This app's settings do not show <name> as held. Only the run that creates a site writes its keys and passwords: create the site again, or the site's owner must place the key. Nothing was stored or sent." The same holds for funds-on on a funds site whose key or token is missing.

**Before launch:** create the site again (sites are throwaway). Only the site's owner places keys; no workflow and no worker does.

**Open:** once real sites exist, a resumed first provisioning would need its own design (for example a route only the owner runs). Nothing here builds it.
