# A message written while an export runs can reach the organizer's copy

**Gate:** launch. Not a pilot blocker.

The organizer's site export leaves private messages out. It finds the rows tied to a conversation (notices, activities, file usage, queued jobs and the rest) before the database dump starts. A message sent during those seconds is written after its ids were collected, so its notice and activity rows can go into the copy as ordinary rows. The message tables themselves always stay out, so its words do not.

**Why it waits:** an export is a rare action, taken by one organizer, and the window is the few seconds of the dump.

**To close:** do one of these:
- pause writes for the export, as the nightly backup already does with its pause;
- after the dump, collect the ids again and refuse or redo the export if the set grew.

Source: outside re-read of MESSAGES FIX 1 (`~/orch/msg-delta-codex.md`), orchestrator ruling 8, 2026-11-12.
