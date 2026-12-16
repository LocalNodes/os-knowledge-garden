---
created: 2026-11-28
title: On a site made with one of our demo modules, nothing says "saved", "joined" or "reported"
area: docker/entrypoint.sh (the demo content step); the four demo modules; tests/walk (its sites use a demo module)
source: the site manager's jobs lane on 2026-11-28, from the code and the start script's own comment; fits a run of 2026-11-26 on a walk site; the lane's own run on a built image follows with its walk
severity: not rated (no data wrong, nothing leaks; a person gets no confirmation of what they did)
gate: before a site that people use is made with a demo module; before launch at the latest
---

Open Social's demo content module drops every status message while it is on. Each of our demo modules requires it. The start script turns it off again only for sites made from a content pack; a site made with the neighbourhood, Boulder, Portland or LocalNodes demo module keeps it on. On those sites a person who saves, joins, signs up or reports sees no confirmation line of any kind. Pages that draw their own message (the organizers' Reports page) are not affected.

It also means every walk site, which is made with a demo module, has never shown a status message, so no walk has checked one.

Fix, later: after the demo content is in, the start script removes the loader and the demo content module for every demo module, as it does for packs today (the content stays), with the module list read back; and the walk checks one confirmation line.
