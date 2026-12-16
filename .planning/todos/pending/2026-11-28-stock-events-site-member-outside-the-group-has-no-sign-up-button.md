priority: P1 | cluster: events
created: 2026-11-28
title: On a group's event, a site member who is not in the group has no sign-up button, while a visitor without an account has one
source: the stock check, row 36. Seen on a running stock site, Open Social 13.1.0.

A verified member who is not in the group sees a public group event with no button at all. A signed-out visitor on the same event (with sign-up without an account on) can sign up. The member gets the button once the event has its "enroll outside group" field set (`field_event_enroll_outside_group`, off by default).

For a meetup that lives on public events this is the wrong default. To decide when the meetup defaults are written: set the field by default for public events in open groups, or say on the page that joining the group comes first.
