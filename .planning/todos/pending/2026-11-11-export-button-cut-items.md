---
created: 2026-11-11
title: Export this site, the three items cut from the first build
area: platform
gate: launch
---

# Export this site: three items cut from the first build

The first build of the "Export this site" button (plan: `.planning/research/EXPORT-BUTTON-PLAN-1111.md`, section "First build") is pilot-grade. These three were cut on 2026-11-11 and must be decided before any site outside a pilot is opened.

1. **Sign-in without a password.** The first build asks for the manager's current password at the request and at each download. A manager who signs in with a wallet or an email link has no password and sees "Ask for export help". Before launch: either an emailed one-time code with a guard against a just-changed email address, or a fresh sign-in proof from the provider. Until then the help path must be answered by a named person (pilot checklist I18).
2. **Disk space across sites on a shared server.** The first build checks free space on the site's own volume before it starts and before it publishes, with a 5 GiB ceiling. It does not reserve space against other sites on the same server, so two large exports at once could fill the disk. Before launch: a host-wide reservation, or a host rule of one export at a time.
3. **A record of past exports.** The first build keeps the current request and the last successful export (who and when). Before launch: decide whether managers need a longer history (the plan proposed 90 days) so a house can answer "who has taken a copy of our records".

Not on this list: the helper's full restore and the fresh-site library import are pilot obligations (checklist I09 and I10), and (withheld from the public copy: a legal question).
