# 51-02 summary: the calendar file, built from the event

## Commits
- ed37303b6 red (Unit `EventCalendarFileTest`, Functional `EventCalendarRouteTest`).
- 26ee84ca0 green: `src/Calendar/EventCalendarFile.php`, `src/Controller/EventCalendarController.php`, `src/Plugin/SocialAddToCalendar/EventICal.php`, route `localnodes_events.calendar` (`/event/{node}/calendar.ics`), the plugin alter in `localnodes_events.module`, the old free-text route closed (`_access: 'FALSE'`) in `AttendeeListRouteSubscriber`, dependency `social_event_addtocal`.
- 8d93cf4d4 fix round (all four review findings): an event with no end gets no DTEND; a time in the repeated autumn hour is written in UTC; the tests read the file's own VTIMEZONE rules (mutation-checked: 2 fail on 26ee84ca0); the plan's verify command names the files (a pattern filter's sidecar mode skips the Functional group).

## Runs (joined ref: hub main 69a176592 merged as 37bbd61ab)
- Unit, on 23f2873f8 (clean tree): `OK (10 tests, 263 assertions)`.
- Functional `EventCalendarRouteTest`, 08:56 to 09:04: `OK (3 tests, 34 assertions)`. Tree: 37bbd61ab with two uncommitted edits outside 51-02 (a diagnostic method in `OrganizerNoticeTest`, never committed; the 51-09 install function, committed after as 23f2873f8; with SITE_TIMEZONE unset it leaves UTC). The 51-02 files equal 23f2873f8.
- php lint: every PHP file changed from ed37303b6^ to 23f2873f8, no errors.
- Exit code of the Functional runner is 1 with the OK line: the deprecation-notice report, not a failure.

## The old route (`/add-to-calendar/ics?title=…`)
- Signed out: redirected to the log-in page (no file).
- Signed in (a member): **403**, "Access denied" (browser output of this run). The plan accepted 403 or 404; the must-have line said 404: it is 403.
- The event page's HTML has no link to `add-to-calendar/ics` (asserted).

## Reviews
- Codex pass 1: `.chief-reviews/51-02-codex-pass1.md` "VERDICT: 0 HIGH, 1 MEDIUM, 3 LOW."
- Codex pass 2 (fresh session, same brief): `.chief-reviews/51-02-codex-pass2.md` "VERDICT: 0 HIGH, 0 MEDIUM, 3 LOW."
- Brief: `.chief-reviews/51-02-codex-brief.md`. Gemini owed: `.chief-reviews/51-02-gemini-prompt.md`.
- Fix round used (8d93cf4d4).

## What a redeployed site gets
All of it, from code after `drush updatedb -y && drush cr`: the new route, the plugin alter (the "Add to iCalendar" link now points at the event's own file) and the old route closed. No config. `social_event_addtocal` is already on (`_localnodes_platform_configure_event_calendar()` turns on the calendar with ical); it is now a declared dependency of `localnodes_events`. To be read back on the walk's existing-site leg (51-11).
