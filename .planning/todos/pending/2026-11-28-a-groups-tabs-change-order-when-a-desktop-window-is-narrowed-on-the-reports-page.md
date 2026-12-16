---
created: 2026-11-28
title: A group's tabs change order when a desktop window is narrowed on the Reports page
area: look; group tabs
source: Codex, second read of the built site manager's daily jobs on 63430ebe5 (finding 3); the first read names the same order in two phone pictures. From reading and the pictures.
severity: LOW (the reviewer's rating)
---

An organizer opens a group's Reports page at desktop width and then narrows the window across 900 px (or turns a tablet). `showCurrent()` in `html/modules/custom/localnodes_platform/js/group-tabs.js` (about line 109) has moved Reports into the visible list, and the theme then lays the tabs out in that changed order: Reports stands before Topics or Fund instead of last.

Opened fresh on a phone the order is as drawn: on the site moved from the published version to 63430ebe5 the strip read "... Invitations | Reports*" with the active tab in view 6 of 6 times (`lead-handoff/cut-walks/site-manager-jobs-1128/site-manager-jobs/strip-final-63430eb/strip.txt`).

Fix named: keep the declared order and put it back when the window becomes narrow, before scrolling to the current tab.
