---
quick_id: 261124-ah6
status: complete
branch: export-refusal-off
base: ccde4991
---

# Export refusal off; direct messages stay out of the copy

## Outcome

With direct messages on and the export allowed to run, the site export now starts and its copy holds no
direct message, no conversation, no participant list, no message-only file and no
extracted text of one. `MessagePrivacyTest` is green. The export switch is
untouched and stays off by default.

## Changes

- Refusal removed: `SiteExporter::MESSAGES_REFUSAL`, `refusal()` and its check in
  `export()`; `ExportManager::refusal()` and its check in `request()`; the
  refusal branch of `SiteExportForm`.
- `ConversationRows`: `key_value` rows of `social_ai_indexing.file_text` whose
  name is a message-only file id are left out (item 1 of
  `2026-11-12-direct-messages-before-offered.md`, which the refusal had been
  covering). The rest of the leave-out was already on main.
- `MessagePrivacyTest::testWholeCopyHoldsNothingOfTheConversation`: the
  participant list is on the site and not in the copy; a stored extracted text
  of the message-only file is not in the copy and the shared file's stays.
  No refusal expectation existed to change.
- `SiteExportButtonTest`: the refusal test is now
  `testExportStartsWhileDirectMessagesAreOn`.
- Todos: the 11-14 test todo moved to done; the 11-12 todo's Export line says
  the refusal is lifted and which of its items stay open (3, 5, 6).

Taken from `export-scoped` (`08363a42`): the refusal removal and the two
participant-list lines. Not taken: GroupScope and its scoping, the RESTORE and
screen rewording, `packFiles` rewrite, `ConversationRows::rows()` streaming.

## Proof (DDEV `ln-export-refusal-off`, one process at a time, load under 12)

Runner: `scripts/run-phpunit.sh` with this site's network, web container and image.

- MessagePrivacyTest (web): `OK (9 tests, 5681 assertions)`
- Platform Kernel/Export: `OK (39 tests, 341 assertions)`
- Platform Unit/Export: `OK (68 tests, 226 assertions)`
- SiteExportTest: `OK (14 tests, 147 assertions)`
- localnodes_messages Unit: `OK (2 tests, 15 assertions)`
- PackWalkTest (web): `OK (2 tests, 24 assertions)`

Mutation checks on `testWholeCopyHoldsNothingOfTheConversation`, each one red:

- message table patterns emptied: `Tests: 1, Assertions: 19, Failures: 1.` (subject in the copy)
- conversation row filter bypassed: `Tests: 1, Assertions: 21, Failures: 1.` (message-only file in the copy)
- message-only files packed: `Tests: 1, Assertions: 21, Failures: 1.` (file in the copy)
- `key_value` rule removed: `Tests: 1, Assertions: 22, Failures: 1.` (extracted text in the copy)

## Codex read and the one fix round

Codex (`CODEX_HOME=$HOME/.codex-laptop`) on `411e307e`: `VERDICT: HIGH findings`, three HIGHs from code reading. The chief ruled that each gets a run. All three reproduced:

- A deleted conversation left its attachments on the site with no usage record, and the export carried them: `Tests: 1, Assertions: 12, Failures: 1.` Fix: `localnodes_messages_private_message_delete()` deletes files used only in a message.
- A message-only file stored under a `./` path went into the copy, and an attachment written during the dump went in too (the drush path has no write pause): `Tests: 2, Assertions: 12, Failures: 2.` Fixes: `SiteExporter::canonicalPath()` before the tar exclusion; the exporter fingerprints the conversation data at classification and after writing, and stops and deletes the archive if they differ.

Final tree (all one process at a time):

- MessagePrivacyTest (web): `OK (10 tests, 5698 assertions)`
- ExportMessageFilesTest: `OK (3 tests, 23 assertions)`
- Platform Kernel/Export: `OK (42 tests, 364 assertions)`
- Platform Unit/Export: `OK (68 tests, 226 assertions)`
- SiteExportTest: `OK (14 tests, 147 assertions)`
- localnodes_messages Unit: `OK (2 tests, 15 assertions)`
- PackWalkTest (web): `OK (2 tests, 24 assertions)`

Mutations of the fixes, each red: delete hook off `Tests: 1, Assertions: 11, Failures: 1.`; no canonical path `Tests: 1, Assertions: 6, Failures: 1.`; no after-check `Tests: 1, Assertions: 7, Failures: 1.`

MEDIUMs go to `.planning/todos/pending/2026-11-24-export-messages-on-codex-leftovers.md`. Codex only, Gemini pass owed.

## Second round (Codex confirm read of `447b9595`)

Codex: `VERDICT: HIGH findings`, three. The laptop lead ruled that all three are closed in this round, each test failing first:

- Leading backslash in a stored path: `Tests: 1, Assertions: 7, Failures: 1.` Fix: the target comes from Drupal's `StreamWrapperManager::getTarget()`, then `canonicalPath()`.
- Bytes that cannot be unlinked: `Tests: 1, Assertions: 6, Failures: 1.` Fix: the delete hook removes the bytes first; if they remain, it keeps the record with a `localnodes_messages` usage row, so the export leaves the file out.
- A job queued and done during the export: the failure in `Tests: 2, Assertions: 10, Errors: 1, Failures: 1.` (run together with the unlink test, whose error was a test set-up issue, fixed before its own red run). Fix: `queue`, `advancedqueue` and `user_activity_digest` are structure-only in the export (`PENDING_WORK_TABLE_PATTERNS`); the backup keeps them. `MessagePrivacyTest` now expects no queued job in the copy.

Runs on the round-two tree: ExportMessageFilesTest `OK (5 tests, 36 assertions)`; Export Kernel `OK (44 tests, 377 assertions)`; SiteExportTest `OK (14 tests, 147 assertions)`; MessagePrivacyTest `OK (10 tests, 5695 assertions)`. Mutations: kept usage row removed `Tests: 1, Assertions: 6, Failures: 1.`; pending-work tables kept `Tests: 1, Assertions: 6, Failures: 1.`

## Open

- Item 5 and the alias half of item 6 of the 11-12 todo, and the MEDIUMs, in the leftovers todo.
- The `export-scoped` lane rebases on this branch.
