priority: P1 | cluster: events
created: 2026-11-28
title: The sign-up mail of a stock event names no date, time or place, carries no calendar file, and shows a raw token
source: the stock check, rows 5 and 14 (.planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK.md). Seen on a running stock site, Open Social 13.1.0.

A member who signs up gets "You've enrolled for an event": the event's name and a link, then the raw text `[social_event:online-addition]`. A visitor without an account gets "You are enrolled in the event …" with a cancel link. Neither mail says when or where, and neither has an .ics attachment or a calendar link (the add-to-calendar module only adds a button to the page).

The prototype's event bar needs the date, time, place and a calendar file in that mail. The raw token is a stock defect: a draft upstream issue with the repro belongs with it. Nothing built here.
