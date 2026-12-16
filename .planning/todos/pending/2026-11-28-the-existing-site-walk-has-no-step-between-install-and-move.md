---
created: 2026-11-28
title: The existing-site walk has no step between the install and the move, so content cannot be put on the old site first
area: tests/walk/existing.sh
source: the walk of the three-item cut on 2026-11-28 (its worker ran a copy of the script outside the repository, six added lines, quoted in that walk's summary)
severity: not rated (tooling)
gate: none; wanted before the next cut's walk
---

The script installs a site from the published version and at once starts it on the cut. A cut whose point shows only with content made before the move (people, an event, a sign-up and its notices) cannot put that content on the site while it still runs the published version.

Fix: two optional steps, one before the start on the cut and one after it before the pages are opened, each running a file the walk names; the summary says which content was made on which version. The copy used on 2026-11-28 is in lead-handoff/cut-walks/1128a/tooling/existing-here.sh.
