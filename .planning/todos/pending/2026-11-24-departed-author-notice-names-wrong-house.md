---
created: 2026-11-24
title: In a page shared by two houses, the leaver's panel and the organizer's close link can name the wrong house
area: houses
files:
  - html/modules/custom/localnodes_platform/src/Render/DepartedAuthorNotice.php
  - html/modules/custom/localnodes_platform/src/Access/DepartedAuthorAccess.php
---

## Problem

LOW, from the Gemini read of `aa02149a`. `memberNotice()` and `readingPanel()` check `canRetainView()` once. Their loop over houses then checks only the departure time, membership and the closed flag, not the owned-pages record or the created time. Take a page in houses H1 and H2, where the reading comes through H2. The panel can show H1 and its date, and an H1 organizer can be offered a close link that leaves the H2 reading open. Access is not widened; the visible text and the close link point at the wrong house.

## Solution

Put the per-house check (departure time, created time, owned-pages record, not closed) in one `DepartedAuthorAccess` method. Use it from `canRetainView()` and from both loops. Add a kernel case with a two-house page.
