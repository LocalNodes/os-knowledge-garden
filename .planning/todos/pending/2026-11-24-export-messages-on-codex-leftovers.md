# Export with direct messages on: what the Codex read left open

**Found:** 2026-11-24, Codex read of `export-refusal-off` (`411e307e`), quick task 261124-ah6. Gemini pass still owed (the chief runs it after the quota reset).

**Closed in that branch, each reproduced by a run first:**
- A deleted conversation left its attachments on the site as unused files, and the export carried them. `localnodes_messages_private_message_delete()` now deletes files used only in a message (`MessagePrivacyTest::testDeletedConversationLeavesNoAttachment`).
- A message-only file stored under a path with `./` went into the copy. The path is now normalized before the tar exclusion is built (`SiteExporter::canonicalPath()`, `ExportMessageFilesTest::testDotSegmentPathStaysOut`).
- A message or attachment written during the export (drush has no write pause) went into the copy. The export now stops and deletes the archive when the conversation data changed while it ran (`ExportMessageFilesTest::testWriteDuringExportStopsIt`).

**Closed in the second round, from the Codex confirm read of `447b9595`, each reproduced by a failing test first:**
- A stored path with a leading backslash was not excluded. The target is now read with Drupal's own `StreamWrapperManager::getTarget()` before `canonicalPath()`.
- A message file whose bytes could not be unlinked lost its record and was packed. The delete hook removes the bytes first; if they remain, it keeps the record with a `localnodes_messages` usage row, so the export still leaves it out.
- A queued job naming a conversation, queued and done between the export's checks, travelled. The export now leaves the rows of `queue`, `advancedqueue` and `user_activity_digest` out (`SiteExporter::PENDING_WORK_TABLE_PATTERNS`); the backup keeps them.

**Still open (MEDIUM, not run):**

1. **Whole `key_value` table held in memory.** When a message-only file has stored extracted text, `touches()` selects `key_value` for rewriting, and `ConversationRows::rows()` then loads all of it with `fetchAll()`. The `export-scoped` lane already streams `rows()` (a generator). Take that hunk when that lane rebases.
2. **Unrelated queued jobs dropped on an id match.** Item 5 of `2026-11-12-direct-messages-before-offered.md`; Codex points to `CreateActivityAction.php:28`, which queues node ids without a type. No longer reached by the export, which now leaves every queued job out; `ConversationRows`' queue rules are still there and still have this bug, in case they are used again.
3. **Aliased file records.** Item 6 of the same todo: `secret://x` used only by a message and `private://x` used by a node name one physical file, and the export removes bytes the node needs. Over-removal, not a leak.
4. **A file uploaded for a message not yet sent** is a temporary file with no usage record, so it goes into the copy like any temporary upload. Not reported by Codex; noticed while fixing the write-during-export case.

**Owner:** whoever next works on direct messages, or the `export-scoped` lane for item 1.
