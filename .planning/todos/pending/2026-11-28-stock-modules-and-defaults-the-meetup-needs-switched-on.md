priority: P1 | cluster: recipes
created: 2026-11-28
title: The stock modules and settings a meetup site needs are off after a stock install
source: the stock check, rows 2, 6, 7, 16, 17, 29, 37, 38, 49 and 53. Seen on a running stock site, Open Social 13.1.0.

A stock install switches on only one optional feature (the flexible group). For the meetup journey these stock parts have to be switched on by our defaults:

- `social_event_an_enroll` (sign-up without an account; also a tick per event)
- `social_event_max_enroll` (places; a tick and a number per event)
- `social_event_addtocal`, and then its two settings, which are empty after the module comes on
- `social_event_enrolments_export` (the organiser's CSV; its default columns leave the email out)
- `social_content_report` (reporting; its "Unpublished immediately" setting is yes or no after one report)
- `social_private_message` (direct messages)
- the default email frequency per kind of notice: stock stands on Immediately for 19 of 21; a daily default is set on the site-wide form, and nothing locks it

Stock search needs a Solr service; there is no database search to fall back on.
