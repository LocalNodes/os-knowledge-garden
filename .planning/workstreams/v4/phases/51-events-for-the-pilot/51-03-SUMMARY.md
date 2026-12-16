# 51-03 summary: the organizer is told when someone signs up

## The cause (from runs)
- On the reader's site (published code before the sign-up list rule), our notice check asked whether each organizer may view the **sign-up record** (`event_enrollment`), which only administrators may. `HouseActivityFactory` dropped the organizers when the notice was made: no bell, no mail. Shown by a run with the sign-up list rule's enrollment-view grant taken away (the rule hid the cause: it grants that view to the people who manage the list).
- The red test's first failures ("jobs stay queued", "no mail") were test artefacts, shown by runs: Ultimate Cron runs each job at most once a minute, and our reserved-domain filter drops mail to `@example.com`.
- The daily summary item that stayed in the queue: Open Social's mail builder (`ActivitySendEmailBuilder::preRender`) reads `$params['subject']`, which the summary worker (Open Social's and ours) never sets. Under PHPUnit the warning is an exception, so cron left the item claimed (run). On a real site it is a logged warning and the summary is still sent under "Notification from <site>" (from reading). Fixed on our side, no patch: our summary worker passes an empty subject, which gives the same default subject.

## Commits
- ac51043ce red (Functional `OrganizerNoticeTest`); cee8537d2 red (Kernel `OrganizerNoticeDeliveryTest`); 7b581b52b the Functional test corrected (one minute per cron pass, real-looking addresses, only the sign-up mail counted).
- 7a0c3d32d fix: `GroupNoticeCleanup::signUpNoticeTargets()`: an organizer notice (`activity_on_events_im_organizing`, `request_event_enrollment`) reaches the event's owner or a current co-host, `member_added_by_event_organiser` reaches the sign-up's own person; each only while they may view the event. Used when the notice is made, mailed at once, put in a daily summary, and opened.
- dc149c518, ee66fef33: the daily summary counted by its own mail; the summary sent with its subject, without a warning.
- Fix round: 770a4120a (red) and 1fa3734f9: the notification list (page and notification centre) shows only the notices the viewer may open (`hook_views_post_execute` -> `ActivityRecipientOnlyFilter::dropNoticesTheViewerMayNotOpen()`); 85274a148: a co-host who may not see the event (still a member and co-host) is not told; befeda8a4: the counted summary carries the sign-up text.

## Named deviations
- The plan's Kernel `OrganizerNoticeTest` is a Functional test (the notice runs through the full profile's queues), plus the Kernel `OrganizerNoticeDeliveryTest` in `localnodes_platform` (without the events module, so no other grant decides it).
- `member_added_by_event_organiser` goes to the person signed up, not to the organizers.
- The list fix applies to every kind of notice: a notice whose recipient may no longer open it (left the group, item unpublished, no longer co-host) leaves the list. One fixture of `NotificationsOwnOnlyTest` moved to a public post: its notice was about a post the recipient may not see, which the list now hides.

## Runs on 74e936867 (hub main 2cd5fa3d9 merged)
- Functional `OrganizerNoticeTest`: `OK (3 tests, 43 assertions)`.
- Kernel: see the hand-over (delivery, the notice and notification neighbours, the events module's Kernel tests).
- Mutation checks: list hook off -> `testNoticesTheViewerMayNoLongerOpenAreNotListed` fails; event-view check off -> `testACohostWhoMayNotSeeTheEventIsNotTold` fails (`Failed asserting that 1 is identical to 0`).
- php lint: every changed PHP file, no errors.

## Facts asked by the chief (runs, on 85274a148 and on published 7c05a750)
- A person who signs up themselves gets the confirmation mail when the event's "send confirmation" is on.
- A person an organizer adds gets the bell notice and no mail (Open Social's mail worker asks view of the sign-up record). Todo at the reviewer's MEDIUM; its own small plan later; not by widening who may view a sign-up record.

## Reviews
- Brief `.chief-reviews/51-03-codex-brief.md`. Pass 1 `.chief-reviews/51-03-codex-pass1.md` "VERDICT: 0 HIGH, 1 MEDIUM, 2 LOW."; pass 2 (fresh session) `.chief-reviews/51-03-codex-pass2.md` "VERDICT: 1 HIGH, 0 MEDIUM, 1 LOW."
- Fix round confirms (brief `.chief-reviews/51-03-confirm-brief.md`): A `.chief-reviews/51-03-confirm-a.md` "VERDICT: 0 HIGH, 0 MEDIUM, 0 LOW."; B (fresh session) `.chief-reviews/51-03-confirm-b.md` "VERDICT: 0 HIGH, 0 MEDIUM, 0 LOW." Both note: pager and unread counts may include hidden rows (no words shown); short pages possible.
- Gemini owed: `.chief-reviews/51-03-gemini-prompt.md`.

## What a redeployed site gets
All of it from code after `drush updatedb -y && drush cr`: the notice check, the summary subject, the list filter. No config.
