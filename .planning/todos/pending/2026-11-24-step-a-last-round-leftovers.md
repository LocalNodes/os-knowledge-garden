---
title: Site copy without direct messages, last-round leftovers (command checks its folder late; a download count with a conversation address; two test gaps)
created: 2026-11-24
area: export
gate: before export is turned on at any site
---

# Leftovers from the read of the last round on the site copy without direct messages

From the Gemini read of 2026-11-24 (`lead-handoff/chief/reviews/step-a-last-round-982733e5-gemini.md`, verdict 0 HIGH, 2 MEDIUM, 2 LOW). All four come from reading the code, with no run. The laptop lead decided that the round merges as it is, and these four wait here.

First step: a run on a fresh install that shows whether the download-count module is ever on in our install. If it is never on, MEDIUM 2 cannot occur on our sites and the laptop lead moves this gate to launch.

1. **The command-line export closes the site before it checks its folder (MEDIUM 1).**
   - **Rule:** `drush localnodes:export` refuses an unusable destination folder before it closes the site, as the backup command does.
   - **Today:** it checks the private folder and its options before the pause, but not the destination. With a refused `--destination` (a relative path, or one inside the web root or the files folders), the site closes and waits through the drain before the run fails and the site opens again.
   - **Do:** check `refuseDestination()` with the other refusals, before the pause. Write the failing test first.

2. **A download count stored with a conversation's page address stays in the copy (MEDIUM 2).**
   - **Rule:** no row in the copy shows that a member opened a conversation.
   - **Today:** when Open Social's optional download counter is on, a download records the page it came from. For a file used in a message and also somewhere else, the row can carry the other item's type while its page address is the conversation's (`/private-messages/<id>`). The copy keeps that row, because the file is not a message-only file and the type is not a conversation's.
   - **Do:** treat a download-count row whose page address is a direct-message page as a conversation row, both when deciding which rows stay and when deciding whether the table is filtered. Check that the column exists. Write the failing test first.

3. **The download-count test does not cover a table holding only other-type rows (LOW 3).** The test always has conversation-type rows, so the table is filtered whether or not the "file left out" check runs. Add a run in which the only rows are other-type downloads of a message-only file, and assert those rows are not in the copy.

4. **The command test does not cover the time limit or a failed run (LOW 4).** Nothing fails if the command stops passing the pause's time limit to the exporter, or if a failed export left the site closed. Add a test that the command stops at the time limit and the site is open afterwards, and that it is also open after a failed export.

Already written, not repeated here: two file records pointing at the same bytes (MEDIUM 3 of the earlier read) and the table-name check (LOW 8). Both are in `2026-11-24-message-file-shared-bytes-and-table-names.md`.
