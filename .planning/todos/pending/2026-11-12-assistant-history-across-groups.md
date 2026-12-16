# Assistant history follows a person across groups (launch gate)

**Found:** outside read of the shared-pages change, 2026-11-12 (`~/orch/shared-pages-gate-codex.md` on the desktop; second MEDIUM, older than that change).

**What happens.** The shipped assistant keeps one conversation per person, not one per group. An answer a member got inside group H, with its titles and citations, is sent back to the model as history when the same person later asks inside group G, or after they have left H.

**Why it is not fixed for the first pilots (reason recorded; the founder may reverse this).** The history is the same person's own conversation: text the site already showed them, returned only to them. No other person receives it. The checks on fresh retrieval are not weakened.

**Where it does matter.** When an organizer removes someone for safety and closes their reading (the founder's 11-12 ruling allows this), their saved assistant answers from that group stay in their history.

**To close before a real community goes live:**
- Key the conversation by group, or start a new one when the group changes.
- Drop a person's saved answers for a group when their reading of that group is closed.
- A test for both.

**Also from the same read, filed here:** the raw count of fetched results is written to the log before the access checks. It is a number, not content; review when the logs are next read for the lawyer.
