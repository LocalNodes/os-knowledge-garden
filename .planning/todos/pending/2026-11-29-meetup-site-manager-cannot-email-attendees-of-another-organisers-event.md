priority: P2 | cluster: events
created: 2026-11-29
title: On a meetup site a site manager who opens another organiser's attendee list cannot email the people they select
source: the review gate of the meetup set-up (Codex, first pass, review ref 0946b651d). Rating as given by the reviewer: MEDIUM, from reading, no run. The second pass did not raise it.

How it would happen, as the reviewer gave it: a site manager opens another organiser's public event, goes to its attendee list, selects attendees and tries to email them. Turning on `social_event_an_enroll` (a meetup recipe module) replaces the configured email action with `social_event_an_enroll_send_email_action`. The project's own scoped access overrides only the original action. The replacement allows event owners, co-hosts and holders of `manage everything enrollments`, and ignores the scoped permission that let the site manager into the list, so the selected enrolments fail its access check. It can recur whenever staff help another organiser write to attendees, which on a small meetup site is an occasional job.

Reviewer's fix: make the replacement action follow the same scoped access as the attendee list (`attendee_list_access`), keeping its support for guests who signed up without an account; test sending as a site manager after the meetup recipe is applied, and refusal for events in members-only groups outside the site manager's reach.

Not fixed in the phase: MEDIUM, no private data or money involved. The organiser of the event can still email their own attendees.
