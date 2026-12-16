priority: P1 | cluster: privacy
created: 2026-11-28
title: The meetup set-up turns on member and event sign-up export for staff before its columns are set
source: the meetup set-up's probe, reading 1 (60-PROBE.md), and a second read on a recipe-built test site (plan 60-05). The member export module (`social_user_export`, pulled in by the event export module) and the sign-up export module are on after the recipe. Stock's install grants `administer social_user_export` to the site manager and `manage all enrollments` to the content manager and site manager. On the probe's site and on the test site no role held either one; the probe reads that as the platform's role protection (from code, not shown by a run per permission). The administrator's fixed list withholds both.

Stock's export writes a file of members or of an event's sign-ups, and the columns it writes are stock's own; this step has not read them against what members have chosen to hide. Today no role is given the export on a meetup site, but the modules are on and stock's grants are what a later role change would reach, so the export must be settled before any staff role is given it.

The later step that sets the export's columns owns the fix: it decides which columns exist, and which staff role may export at all.

## Review finding, 2026-11-29 (rating as given by the reviewer: HIGH)

Codex, both passes on review ref 543f2a5e0 (the review gate of the meetup set-up), same finding twice, rated HIGH, from reading, no run. The reviewer's path: the event export module pulls in `social_user_export`, which adds an export action to the People list. An administrator opens People, selects members, exports them and opens the file. Stock's `pluginAccess()` returns every export column to anyone holding `administer users`, so withholding `administer social_user_export` does not close it, and the "Group memberships" column writes each exported person's group names and ids, members-only groups included, without asking whether the administrator may see those groups. Reviewer's rating note: private data shown to someone who should not read it keeps its rating whatever the odds. The finding is about members-only groups and the administrator role, so the lane's reading is that it waits at the launch gate; the journey lead decides whether it blocks the meetup cut, because this phase's recipe is what turns the export on. Open, not fixed.

So the earlier note that no role holds the export is not enough: the administrator's `administer users` already reaches every column, whatever `administer social_user_export` says.

Reviewer's fix: a project-owned export restriction that enforces safe columns and group and field access regardless of `administer users`, covering the People export and the enrolments export; a Functional test that exports someone in a members-only group the administrator cannot view and reads the file. Changing the export configuration alone cannot stop it.

## Journey lead's ruling, 2026-11-29 (rating unchanged: HIGH)

The fix round of the meetup set-up's review gate takes `social_event_enrolments_export` out of the meetup recipe (D-24 in 60-CONTEXT), so no site built by Phase 60 has either export module. The finding stays open at HIGH as a hard condition on Phase 63 (ROADMAP Phase 63, criterion 3): the module is switched on only together with the reviewer's fix (a project-owned restriction covering the People export and the attendee export, whatever `administer users` says) and the reviewer's Functional test that exports a member of a members-only group the administrator cannot view and reads the file.
