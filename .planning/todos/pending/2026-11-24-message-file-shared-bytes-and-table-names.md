---
title: Deleting a message's file when another file record points at the same bytes; and one table-name check
created: 2026-11-24
area: export
gate: launch
---

# Two leftovers from the second read of the site copy without direct messages

From the Gemini read of 2026-11-24 (`lead-handoff/chief/reviews/step-a-final-ee0fed25-gemini.md`), both from reading, no run. Left out of that work's last round on purpose (laptop lead, 11-24).

1. **Two file records, the same bytes (its MEDIUM 3).** A file used only in a deleted message is removed with the message. The check that it is used nowhere else looks at the file's record. If a second file record points at the same stored bytes (another address form for the same path), removing the message's file would remove bytes another item still uses. Normal uploads do not make such a second record. Do: before removing the bytes, look for another file record that resolves to the same stored path; if there is one, remove only the message's record. Failing first.

2. **A table-name check uses the singular names (its LOW 8).** `ConversationRows::hasConversations()` asks for tables `private_message` and `private_message_thread`; the real tables are plural. Not reachable from the export today, because the pending-work tables it guards are left out whole; a test hides it by creating the singular table. Do: check the real names (or remove the now-unused filtering) and correct the test.

Also for whoever makes the cut that carries this work: the slice's word scan has to cover the code comments rewritten in the last round (the list is in that round's report).
