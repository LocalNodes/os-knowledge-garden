# Phase 51: events good enough for a meetup pilot

**Status:** plans only, no build. Branch `plans-events-for-the-pilot` (hub only), from hub main `35576b0f0`.
**Rulings:** register E4 to E12 (the laptop lead's, 11-26) and E13 to E18 (his answers to the canvas questions, about 03:30), with E1 (US-style dates, zone named), G1, G2, G9, G14, G17, S11 and W1.
**Evidence:** `~/Code/localnodes/lead-handoff/chief/EVENTS-FOR-A-MEETUP-PILOT-1126.md`, with its pictures, scripts, caught mail and `.ics` in `~/Code/localnodes/lead-handoff/events-pilot-walk/` (a browser run of public main 156c760 on the neighbours demo, funds-site shape).
**Pilot:** one community with a few like groups, pitched against event sign-up sites; events carry the pitch (`.planning/pilot/FIRST-PILOT-NOTES.md`).
**Canvas:** `~/Code/localnodes/lead-handoff/events-pilot-canvas-1126/` (19 screens). **No approved screen** for any page of this phase. Contract: `51-UI-SPEC.md`, written from that file.

## Goal

A meetup organizer in a public group makes an event that is public, open to anyone and sends a real confirmation, and is told when people enroll. A newcomer goes from a shared link to "on the list" by one account form and one email link. Capacity and an attendee export are on, and only the event's organizers (and a site manager outside members-only groups) reach the list or the export. A co-host no longer hides the maker. The three broken looks are fixed. Real mail is proven on staging before the pilot.

## Decisions

- **D-01 One new module of ours,** `localnodes_platform/modules/localnodes_events`, required by `localnodes_platform`. It requires `social:social_event_max_enroll` and `social:social_event_enrolments_export` (and so `social_user_export`). Its `hook_install()` makes every install-time setting of this phase that Open Social's config already holds (author as organizer, the confirmation template's email destination off, the site manager's new permission). Its code holds the form's starting ticks, the access rule, the mails, the calendar file and the waiting event. A redeployed site gets the module through the start script's required-modules step (51-RESEARCH §0), so it gets every item except the site's time zone. No update hook, no start-script line, no `drush config:set`, no renamed setting. Chosen by the laptop lead (E15, answer to Q3).
- **D-02 Starting ticks** (E4, E14, E15): set on the event ADD form by our form alter, from the group's own visibility. They are never set through the site-wide visibility setting, and never through the field configs. The rows are in UI-SPEC screen 10. Events made in code keep Open Social's defaults; the Cryptorado pack sets the fields on its own events (told to the pack lane through the chief).
- **D-03 Members-only scope** is phase 49's rule (49-CONTEXT D-01), in one class `MembersOnlyScope`. Whichever phase lands first adds the class, and the other uses it. Under this rule an event is "members-only" when any of its groups is members-only or its own visibility is "group".
- **D-04a The attendees' own tab** (names only, no emails) keeps Open Social's behaviour: open to anyone who may view the event unless the organizer ticks "Hide enrollments"; members-only events only to members. Not a new rule; whether it should start ticked is an open question for the laptop lead (51-QUESTIONS).
- **D-04 Who reaches the management list (Manage enrollments), its bulk actions and the export** (E8, E16): anyone who may view the event now AND is the event's maker, a co-host, a holder of our new permission "manage enrollments outside members-only groups" (the site manager) for events outside members-only scope, and user 1. Everyone else is refused, at the route, at the action and at the file (51-RESEARCH §5).
- **D-05 The export** is our subclass of Open Social's action. It has fixed columns, display name and email, for everyone. The file is temporary with no file usage, deleted by our own cron after 6 hours, and served only to the person who made it while they still pass D-04 for that event.
- **D-06 The confirmation is our own mail,** sent at once with the `.ics` attached. Open Social's activity email for it is off, and the bell entry stays. The body follows E13: full details where any signed-in person may see the event, else one plain line and a link.
- **D-07 The organizer's notice** stays an activity (bell and email, following the organizer's own email frequency). It goes to the maker and every co-host. Its email paragraph is a token of ours that renders the E13 line per event.
- **D-08 The calendar file** is built by our own route from the event. The "Add to iCalendar" link points to it through Open Social's plugin-alter hook, and the old free-text route answers 404. Nothing of Open Social is patched.
- **D-09 The waiting event** is stored on the server against the new account and used only by a POST step (the one-time page's "Sign in", or the funds-site sign-in's last step). Every enrol rule is checked again at that moment. Opening a mail link alone changes nothing.
- **D-10 Capacity is enforced on the server** at enroll: by Open Social's AJAX submit, through our form submit check, and by our waiting-event step. Open Social's own check is a disabled button only.
- **D-11 Time zone** (E18): the sign-up form asks (a separate repository; plan 51-10 builds there), the provision workflow passes `SITE_TIMEZONE`, and `localnodes_platform_install()` writes it. New accounts start on it. It reaches fresh sites only.
- **D-12 Words:** every word a visitor or mail reader reads is in UI-SPEC, marked fixed or draft. "Enroll" stays (Q6, the owner's).
- **D-13 Pre-existing access finding, shown by a run 11-26** on a local build of published main 156c760 (record: `~/Code/localnodes/lead-handoff/events-pilot-manage-list-run-1126/RESULT.md`): an ordinary member who can see an event reaches its Manage enrollments page, in an open group and in a members-only group they belong to. 51-01's test turns this into a failing-first test, then closes it. It is a privacy finding, so it keeps its rating whatever the odds; it is listed in the report.

## Build order and the owner's look

Waves are serial for the plans that touch the one module (01 → 02 → 03 → 04 → 05 → 07 → 06 → 11), so no two change the same file at once; 08 and 10 touch other files and run in wave 1; 09 shares localnodes_platform.install with 01, so it follows 01 in wave 2. The ruling's order (E4 to E10) is the order of what visitors see: the pages and mails are delivered in that order after the owner's look. Work that changes no page (access, the calendar file, the organizer notice's delivery, the zone's site half) is preparation and builds first; capacity's server check (51-07's PlacesLeft) is built before 51-06 because the sign-up path uses it.

| Plan | What | Page change? | Waits for the owner's look? |
|---|---|---|---|
| 51-01 | The module; who reaches the attendee list (closes D-13); refusal tests | No (people who should never have reached the list are refused) | **No: can build now** |
| 51-02 | The calendar file built from the event | No (a file; no screen) | **No** |
| 51-03 | The organizer's notice reaches every organizer (cause found, bell and email as built) | No (as-built words) | **No** |
| 51-09 | Time zone, site half: workflow input, compose, install, new accounts | No (the zone shown is right; no layout or words change) | **No** |
| 51-04 | Starting ticks; co-host listed with the maker | Yes (form start, Organizers box: screens 10, 13) | **Waits** |
| 51-05 | The confirmation mail and the organizer mail words | Yes (mails: screens 8, 8b, 9, 9b) | **Waits** |
| 51-06 | The shorter sign-up path, both doors | Yes (screens 2, 2b, 3 to 7b) | **Waits** |
| 51-07 | Capacity and export on; the attendee list on a phone | Yes (screens 10's limit box, 11, 12) | **Waits** |
| 51-08 | The calendar's tab row; the assistant button on a phone | Yes (screens 14, 15) | **Waits** |
| 51-10 | Time zone, sign-up app half (other repository, PR-ready branch with its Codex reads) | Yes, a field on the public sign-up form: **no approved screen**; the unit draws it first | **Waits** for the laptop lead's look at that drawing |
| 51-11 | The gate: suites, the walk against the canvas with the existing-site leg, the staging mail step for the laptop lead, `/gsd-ui-review 51`, reviews | — | after all |

**After the pilot starts** (E11, a later separate part, not mixed in): phase 51.1, `../51.1-events-after-the-pilot-starts/` (a day-before reminder; a group filter on the site-wide events list). Not now, no plan: waitlist, repeating events. RSVP without an account: with the owner, nothing planned (E6).

## Personal data (51-RESEARCH §8)

New mails carry another person's details only in the organizer's mail (the attendee's display name, for events any signed-in person may see). The export is the one place emails are handed out, to the people of D-04 only. Members-only events: no event title, place or attendee name leaves the site by mail (E13).

## What a redeployed site gets

`51-REDEPLOY.md`.

## Out of scope

- RSVP without an account (`social_event_an_enroll` stays off; E6).
- A waitlist, repeating events (E11).
- The day-before reminder and the group filter (phase 51.1).
- Twitter/X card tags, a sitemap, the preview image's expiring link (the reader's "next after those" list: not ruled).
- The reader's side note (the administrator shown a member's name on `/group/9/setup`): the administrator-role lane's (G15).
- Two people taking the last place in the same instant (LOW, unlikely; todo `2026-11-26-event-last-place-race.md`, written by 51-07).
