---
phase: "51"
slug: "events-for-the-pilot"
status: approved
reviewed_at: "2026-11-26"
shadcn_initialized: false
preset: none
created: "2026-11-26"
---

# Phase 51 — UI Design Contract

> The visual and interaction contract for phase 51's pages and mails. It is written FROM the canvas file `~/Code/localnodes/lead-handoff/events-pilot-canvas-1126/index.html` screen by screen, with `NOTES.md` beside it, and nothing else restates the screens. Order of 11-26 03:03 (owner's question, laptop lead's order): the contract comes before planning or building. After the build, `/gsd-ui-review 51` runs beside the walk's canvas leg. Checked by gsd-ui-checker (sign-off at the end).

## Sources and approval state

| Source | Path | State |
|---|---|---|
| Canvas "Events for the pilot", 19 screens (1 to 15, plus 2b, 7b, 8b, 9b) | `~/Code/localnodes/lead-handoff/events-pilot-canvas-1126/` (`index.html`; pictures `NN-<id>-desktop.png` 1280 wide and `NN-<id>-phone.png` 390 wide; live drawing `index.html?shot=<id>&frame=<desktop\|phone>`; words and answers in `NOTES.md`) | **Not approved.** Drawn 11-26. The laptop lead answered its seven questions (register E13 to E18, `chief/EVENTS-CANVAS-ANSWERS-1126.md`) and is taking it to the owner. **No page in this phase has an approved screen.** Every page task waits for the owner's look. |
| The built pages it starts from | the events reader's screenshots, `~/Code/localnodes/lead-handoff/events-pilot-walk/desktop/` and `phone/` (build 156c760) | As built; the canvas redraws them in the same look. |

Word markers:
- **fixed** means from a ruling (register row given), or Open Social's own words kept as built.
- **draft** means the canvas's words, not yet ruled. A draft word is built as drawn, and it changes if the owner's look changes it.
- **Q6** marks "Enroll", "Enrolled" and "Cancel enrollment": the owner decides between these and "Going" (E18 note). They stay as built until he answers.

Nothing in this contract holds up the phase's work that changes no page: plans 51-01, 51-02, 51-03 and 51-09 (site half).

---

## Design System

| Property | Value |
|----------|-------|
| Tool | none (Drupal; the Open Social socialblue theme with our colour scheme, as built) |
| Preset | not applicable |
| Component library | none (Drupal render arrays, Form API, Views, the theme's own components) |
| Icon library | the theme's own icons as built; no new icon (the canvas's emoji stand-ins for the clock and pin are the theme's existing icons) |
| Font | Montserrat 400 and 600 for new text; the theme's own 500 and 700 where built (the site's font; files in the canvas's `fonts/`) |
| Mail | the site's existing mail frame (symfony_mailer and our templates: "Hi <name>," and "Sent by <site> · a community on LocalNodes", as caught by the reader). The canvas draws the frame by hand: the built frame wins where they differ, and the words are as below. |

There is no component inventory (`Tool: none`). The pages reuse the event page, the log-in and sign-up pages, the one-time sign-in page, the event form, the Manage enrollments view, the Organizers block and the group calendar view.

---

## Spacing Scale

New elements use only these values (multiples of 4):

| Token | Value | Usage |
|-------|-------|-------|
| xs | 4px | gap between the two lines of a status message |
| sm | 8px | gap between a stacked attendee row and the next one; gap between buttons |
| md | 16px | the space between a new message and the form below it (screens 2, 2b, 3); the phone page gutter (status messages on the event page keep the theme's own message margins, 14px at the sides and 12px above on a phone, as built) |
| lg | 24px | the mail body's padding; the space between the two form columns |
| xl | 32px | the gap between the event's main column and its side box (the theme's own) |

Exceptions: the theme's existing components keep their own paddings as the canvas draws them: the status message 14px/18px, form panels 6px/18px/20px, the tabs 12px/20px (14px on a phone), buttons 8px/13px. Tokens apply only to what this phase adds that the theme does not already style. The canvas's 110px space above the export hint on screen 12 (desktop) only leaves room for the drawn open menu; the built hint sits 16px under the menu button. At the walk the canvas's drawn values are compared, and a difference is fixed or named.

---

## Typography

| Role | Size | Weight | Line Height |
|------|------|--------|-------------|
| Small (hint lines: "You’re going", under the export menu, under the limit, under a full button, the "No email after a few minutes?" line; the mail footer) | 13px | 400 | 1.5 |
| Body (every other new line: status messages, both their lines; mail body) | 16px | 400; the first sentence of a status message and names in bold 600 | 1.55 |

Two sizes and two weights (400, 600) for this phase's own new text. Elements the theme or the built mail frame already style keep their style exactly as the canvas draws them and are not re-specified: page titles (22px, "Log in", "Sign in", "Finish enrolling" uses the one-time page's built title style), the mail header band (18px), the event title (36px), buttons (15px), the tabs (16px), form labels (14px 600), the Enroll button (uppercase, as built).

---

## Color

| Role | Value | Usage |
|------|-------|-------|
| Dominant (60%) | #f4f4f4 page, #ffffff surfaces | page background, cards, mail body |
| Secondary (30%) | #134e4a | footer, mail header band, the "Enrolled" button outline (as built) |
| Accent (10%) | #0f766e | new use only for the ONE primary button on each new page or mail: "Log in" / "Create new account" / "Sign in" / "Finish enrolling" / "See the event" / "See who’s going", and the left border of the mail's facts block (screen 8). As built, not new: the theme's checked boxes and radios and their chosen label (screen 10), table headings (screen 12), the List/Calendar toggle (screen 14) |
| Event action (as built) | #ffc142 | the Enroll button only (Open Social's) |
| Success message | #e7f4ef fill, #9fd3bf border, #14532d text | screens 7 and 7b |
| Information message | #e8f1f7 fill, #a9c8dc border, #1e3a5f text | screens 2, 2b, 3, 4 |
| Destructive | not used | "Remove selected enrollees" is Open Social's existing item, unchanged |
| Link | #115e59 | "Set a password", "send the link again", "Add to iCalendar" (as built) |

---

## Screen by screen

Sample data (site "Northside Commons", groups "Hillside Builders" and "Evening Hosts", event "Builders’ evening: show and tell", people Avery Lane, Jordan Pike, river, Mira Solano, Sam Okafor, 30 places, 13 going) is the canvas's. Real pages show real data. "<event>" below is the event's title; "<when>" is US style with the zone named (E1), for example "Thursday, December 10, 2026, 6:30 – 8:00 pm MST".

### Screen 1 `event`: a public event, signed out (no approved screen)
- Dates on every screen are drawn US style with the zone named (E1, "December 10, 2026, 6:30 – 8:00 pm (MST)"). Where the built page still prints another style, the difference belongs to the platform date filter (todo `2026-11-08-platform-date-formats-twig-filter.md`) and is named at the walk, not fixed by this phase. This phase's own mails and calendar file follow E1 (51-05, 51-02).
- As built (`desktop/10`): banner, "EVENT", title, maker and group, date line with zone, place and address, "Add to iCalendar", Enroll (Q6), comments and likes.
- As built: the count under the comments row, drawn "<n> people are going" (draft; if the built theme words it otherwise, the built words stay and the difference is named, not built).
- Changed: the Organizers box lists the maker first (screen 13). The Enroll button shows because the new starting ticks allow outsiders (E4, E14).
- Control: Enroll, signed out → screen 2 (or 2b on a funds site).

### Screen 2 `signin`: the log-in page after Enroll, funds off (no approved screen)
- As built: "Log in", "Log in with username or email", "Username or email address", "Enter your <site> username or email.", "Password", "Forgot password?", "Don't have an account yet? Sign up", "Log in".
- New, above the form: information message "Log in, or sign up, to enroll in **<event>**. You come straight back to the event." (draft). It replaces Open Social's "Please log in or create a new account so that you can enroll to the event."
- Controls: "Log in" → back to the event (`destination`), where the person presses Enroll as today. "Sign up" → screen 3, keeping the event (destination carried).

### Screen 2b `signin-funds`: the same step on a funds site (no approved screen; card from the sign-in-order work)
- Page title "Sign in" (the sign-in-order work's).
- New: information message "Sign in to enroll in **<event>**. You come straight back to the event." (draft).
- The card below it ("Sign in", "Use a browser wallet", "Email me a sign-in link", "Manager sign-in", "Hacked or phished? Get help") belongs to phase 46.1 / branch `signin-look-three-changes`; this phase builds none of it and follows that branch's built card.
- Control: a sign-in that creates an account ends on the event, enrolled (screen 7b).

### Screen 3 `register`: Create new account, from an event (no approved screen)
- Changed hint under "Email address" (core's, extended because the export hands it to organizers): "The email address is not made public. It is used to contact you about your account, for notifications you choose, and it is shown to the organizers of events you enroll in." (draft).
- As built: "Create new account", "Sign up with email", "Email address", "Username", "I agree to the site terms", "Have an account already? Log in", "Create new account".
- New, above the form: information message "You’re enrolling in **<event>**, <when>." and "After you create your account, we email you a link. Open it and you’re on the list." (draft). Shown only when the destination is an event the signed-out visitor may enroll in.
- Control: "Create new account" → screen 4.

### Screen 4 `check`: back on the event, "Check your email" (no approved screen)
- New: information message, first sentence bold: "**Check your email.** We sent a link to the address you gave. Open it to finish: it signs you in and puts you on the list for this event." Second line, 13px: "No email after a few minutes? Look in your spam folder, or send the link again." (draft).
- Control: "send the link again" → core's password-reset request for the same address (flood-limited); it answers the same whatever happens.

### Screen 5 `welcome`: the welcome email, from an event (no approved screen)
- Subject "Welcome to <site>" (as built).
- New: "Welcome to <site>. This link signs you in and puts you on the list for **<event>**:", button "Finish enrolling", the link written out, "On the page it opens, press Sign in. You land on the event, enrolled." (draft).
- Kept: "The link works once. After that, sign in at <site>/user. Your username is <name>.", "-- <site>", "Sent by <site> · a community on LocalNodes" (fixed, as built).
- Not from an event: the welcome mail is unchanged.

### Screen 6 `onetime`: the one-time sign-in page, event waiting (no approved screen)
- New: title "Finish enrolling"; "This is a one-time sign-in for <name>."; "Signing in puts you on the list for **<event>**, <when>."; "This sign-in can be used only once."; button "Sign in" (draft). Built today: "Set your password", "This is a one-time login for <name>.", "Click on this button to log in to the site and change your password.", "This login can be used only once.", "Log in".
- Control: "Sign in" (the only control that signs in or enrolls) → screen 7. Opening the link alone changes nothing.
- No event waiting: the page is unchanged.
- An event waits but a signed-out visitor may no longer view it, or it no longer takes enrollments: title "Set your password"-page words as built, plus the line "Signing in finishes your enrollment if the event still takes it." (draft), with no event name or time. The same rule decides screen 5's words when the mail is sent: subject "Welcome to <site>", "Welcome to <site>. This link signs you in:", button "Sign in", the link written out, "Signing in finishes your enrollment if the event still takes it.", then the kept lines (draft).

### Screen 7 `going`: landed on the event, enrolled, funds off (no approved screen)
- New: success message, first sentence bold: "**You’re on the list for this event.**" then, by the mail actually sent: "We emailed you the details and a calendar file." (detailed confirmation), "We emailed you a confirmation." (members-only confirmation), or nothing (the organizer turned confirmations off); second line "Want to sign in again later without a link? Set a password." (draft; "Set a password" per E17). Under the button, 13px: "You’re going" (draft).
- As built: "Enrolled" with its menu (Q6), "Add to iCalendar".
- Refusal lines instead of the success message when the enrol checks fail at that moment (draft): "You’re signed in, but this event is full, so you are not on the list. See the group’s other events." / "You’re signed in, but this event no longer takes enrollments. See the group’s other events." ("See the group’s other events" links to the group's Events tab; outside a group, to the site's events page) / "You’re signed in. The event you chose is no longer here." The last one shows on the home page, as does any refusal for an event the person can no longer see.
- Control: "Set a password" → the set-password form of this session.

### Screen 7b `going-funds`: the same, funds on (no approved screen)
- As screen 7 without the second line (E17).

### Screen 8 `confirm`: the confirmation email, an event any signed-in person may see (no approved screen)
- Subject "You’re going: <event>". Body: "Hi <name>,"; "You’re on the list for **<event>**."; a block "When: <when>", "Where: <place name>, <address>" (online: "Where: Online. The join link is on the event page."; none given: "Where: See the event page."), "Group: <group>" (left out outside any group); button "See the event"; "The calendar file is attached. Open it to add the event to your calendar."; attachment `event.ics`; "Can’t come after all? Open the event and choose Cancel enrollment, so someone else can have your place."; footer "You get this email because you enrolled in this event on <site>." (draft; content fixed by E5 and E13).
- Sent at once, only when the event's "Send a confirmation email…" box is ticked.

### Screen 8b `confirm-members`: the confirmation email, members-only event (no approved screen)
- Subject "You’re going to an event in <group>". Body: "Hi <name>,"; "You’re on the list for an event in <group>. The details are on the event page."; button "See the event"; footer "You get this email because you enrolled in an event on <site>." No title, place or attachment (fixed by E13; words draft).

### Screen 9 `organizer`: the organizer's email (no approved screen)
- Subject "New enrollment: <event>". Body: "Hi <name>,"; "**<attendee>** enrolled in **<event>**, <when>."; "<n> people are going." ("1 person is going."); button "See who’s going" (→ the event's Manage enrollments page); footer "You get this email because you organize this event. Email settings" (draft).
- Notification centre line (on the site, not in the mail): "<attendee> enrolled in <event>." (draft; the canvas gives it in the screen's caption).
- Sent to the maker and every co-host, never to the attendee who is also an organizer; follows each organizer's email frequency.

### Screen 9b `organizer-members`: the organizer's email, members-only event (no approved screen)
- Subject "New enrollment in <group>". Body: "Hi <name>,"; "Someone enrolled in an event you organize in <group>."; button "See who’s going"; footer "You get this email because you organize this event. Email settings" (fixed by E13; words draft). The notification centre line is as in 9 (on the site).

### Screen 10 `form`: the event form's starting ticks (no approved screen)
- No new words on the form; Open Social's labels stay (fixed). Starting ticks on the ADD form only:

| Opened from | Visibility | Allow non-group members… | Send a confirmation email… | Enrollment limit |
|---|---|---|---|---|
| no group (community level) | Public | (not shown: no group) | ticked | unticked |
| a public group (any join method) | Public | ticked | ticked | unticked |
| a group seen by signed-in people only | Community | ticked | ticked | unticked |
| a members-only group | Group members | unticked | ticked | unticked |

(E4, E14.) Changing the Group select on the open form re-applies the row of the newly chosen group, unless the organizer has already changed that control. The edit form never changes a saved value. "Public" stays offered in a members-only group when its organizers allow it (G14); it is only not the start.
- New hint under "Maximum number of enrollees": "When the limit is reached, the button reads “No spots left”." (draft).

### Screen 11 `full`: a full event (no approved screen)
- As built: the disabled button "No spots left" (Open Social's; fixed).
- New, under it: "This event is full." (draft).

### Screen 12 `attendees`: the attendee list with export (no approved screen)
- As built (the canvas abbreviates these; the built words win and are not findings): "Details", "Organizers", "Manage enrollments", "<n> enrollees", "Add enrollees", the select-all control (drawn "Select all 13"), "<n> enrollees are selected", "Clear all selected enrollees" (not drawn), "Email selected enrollees", "Remove selected enrollees", the pager (drawn "Showing 25 ▾ of 1"), table headings (as built: "Actions", "Enrollee", "Enroll date", "Operation").
- New in the Actions menu, first: "Export names and emails" with "A file you download, with each selected person’s name and email." (draft).
- New, under the menu (draft; the canvas draws the first): outside members-only groups "Only this event’s organizers and the site’s managers can export. The file holds names and emails: keep it safe and delete it when the event is over."; inside members-only scope "Only this event’s organizers can export. The file holds names and emails: keep it safe and delete it when the event is over."
- After the export: "Your file is ready: Download" / "The export did not finish. Try again." (draft; replace Open Social's "… exported successfully").
- Phone (under 600px): the active tab in view; each person one row: checkbox, picture, name, "Enrolled <date>", a "⋮" opening that row's Actions; no horizontal scroll; the assistant button not over the tabs.
- Who sees this page at all: UI-SPEC does not decide; 51-RESEARCH §5 and register E16 do.

### Screen 13 `cohost`: the Organizers tab with a co-host (no approved screen)
- The maker first with "Created this event", then each co-host with "Co-host" (draft). Built today: only the co-host.

### Screen 14 `calendar`: a group's calendar (no approved screen)
- The group header and the group's own tab row, with "Events" active (as on the list page), then "List" / "Calendar" and the month. Phone: the month as the list of days that have events (draft proposal). The canvas's line "On a phone the month shows as a list…" is a caption for the reader, not page text.

### Screen 15 `assistant`: the assistant button on a phone (no approved screen)
- The canvas draws the round button inside the page's bottom room so the picture shows it uncovered, on both frames; built, it stays fixed at the bottom right on a phone and unchanged on desktop. NAMED CHANGE from the drawing.
- Under 600px: a round 48px button "AI" with the green dot, at the bottom right, and room at the page's bottom so no text sits under it. Desktop: as built.

---

## Copywriting Contract

| Element | Copy |
|---------|------|
| Primary CTA | "Enroll" (as built, Q6); in mails "See the event" / "See who’s going"; welcome mail "Finish enrolling"; one-time page "Sign in" |
| Empty state | Not new: the Organizers box always holds the maker; an event with no enrollees shows Open Social's list as built |
| Error state | Screen 7's refusal lines, each with its next step ("See the group’s other events"); export "The export did not finish. Try again." |
| Destructive confirmation | none new ("Remove selected enrollees" and "Cancel enrollment" keep Open Social's confirm steps) |

No jargon, no chain or wallet words (W1) in this phase's own words. Screen 2b's card words, "Use a browser wallet" among them, are the sign-in-order lane's under ruling S11, which names the browser wallet as the second way in; they are not this phase's and are not changed here. "Enroll" family per Q6.

---

## Focal point per screen

| Screen | The eye goes first to |
|---|---|
| 1 | the Enroll button |
| 2, 2b | the blue line naming the event, then the form or sign-in card |
| 3 | the blue line naming the event |
| 4 | "Check your email." |
| 5 | the "Finish enrolling" button |
| 6 | the event's name and the "Sign in" button |
| 7, 7b | "You’re on the list for this event." |
| 8, 8b, 9, 9b | the first body line, then the button |
| 10 | the starting ticks (no new focal point) |
| 11 | the disabled "No spots left" |
| 12 | the selected rows and the Actions menu |
| 13 | the maker's row, "Created this event" |
| 14 | the month, under the group's tab row |
| 15 | the page text, uncovered |

## UI Considerations

- Every new line is a server-rendered status message or mail text, so it shows without scripts.
- The success and information messages are Drupal messages in the theme's message region (role "status").
- The export item appears only to people allowed to export (51-01's rule); others never see the menu (Open Social already hides the bulk column from non-organizers).
- The stacked phone rows keep the checkbox's label (the person's name) for screen readers.
- The round assistant button keeps its accessible name ("Assistant").

## Registry Safety

| Registry | Blocks Used | Safety Gate |
|----------|-------------|-------------|
| none | none (Drupal; no shadcn, no third-party UI registry) | not applicable |

## Acceptance (how the build is compared)

- At the walk (51-11), each built page and mail is captured, desktop 1280 and phone 390 (mails: the HTML part rendered), in the same state as its canvas picture, and put beside `NN-<id>-desktop.png` / `-phone.png`. Every difference in layout, words and controls is fixed, or listed as a NAMED CHANGE with its reason. A BROKEN LOOK blocks the hand-over.
- After the build, `/gsd-ui-review 51` runs beside that canvas leg.
- If the owner's look changes a picture or a draft word, this contract is updated first and the plans follow it.

## Checker Sign-Off

- Run 1 (gsd-ui-checker, 11-26): BLOCKED on typography (new text at five sizes and three weights). Flags: refusal lines without a next step; no focal points; accent uses not listed; phone gutter 14 against 16, message gap 18, the 110px spacer; words missing (the going count, 9b footer, welcome subject, 2b title, the attendee list's built words, the notification line). Fixed: the canvas's new lines are now 13px or 16px in weights 400 and 600 (screens 4, 7, 8 changed; the notification line moved from the mail to the caption); gutter 16 and message gap 16 in the canvas; contract updated for every flag. Pictures re-shot.
- Run 2 (gsd-ui-checker, 11-26): **Status: APPROVED — UI-SPEC VERIFIED.** Copywriting, Visuals, Color, Registry, Inventory PASS; two FLAGs: bold in mails and on screen 6 drawn at 700, the mail's written-out link and attachment chip at 14px; stacked phone rows and the mail facts block off the spacing scale. All fixed in the canvas the same day (bold 600, both at 13px, rows 8px/16px with an 8px gap, facts block 8px/16px), pictures re-shot. Approval here is the checker's on the contract; the canvas itself still waits for the owner's look.

- Run 3 (gsd-ui-checker, 11-26, after both Codex reads changed words): **Status: APPROVED — UI-SPEC VERIFIED**, all seven dimensions PASS; three non-blocking notes (screen 12's sentence punctuation, NOTES.md's old export line, the theme message icon) fixed or noted.
