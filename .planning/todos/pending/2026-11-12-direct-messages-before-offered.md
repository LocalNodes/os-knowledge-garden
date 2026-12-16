# Direct messages: what must be closed before they are offered

**Gate:** before direct messages are switched on for any community (not a gate on inviting a co-op: they ship switched off for the first pilots).
**Export:** from 2026-11-12 to 2026-11-24 the site export (screen and drush) refused to start while `private_message` was enabled. The laptop lead lifted it on 2026-11-24 (branch `export-refusal-off`): the copy leaves messages, conversations, participant lists, message-only files and their extracted text out, and the web export stays behind its switch, off by default. Of the items below, 1 and 3 are closed on that branch (3 by stopping the export when conversation data changes while it runs), 2 was already closed (`secret://` is mapped to the private archive), and the "canonicalize targets" half of 6 is closed. 5 (over-removal of unrelated queued jobs) and the alias half of 6 stay open: `2026-11-24-export-messages-on-codex-leftovers.md`.
**Decided:** 2026-11-12 by the orchestrator, after the third outside read of the topic still held on a HIGH. The founder may reverse this; he asked on 11-11 whether private messages can be kept private, and the answer today is "not yet well enough to offer".
**Source:** desktop `~/orch/msg-delta2-codex.md` (read of `0c1ab258..8defd134`), earlier `t-messages-codex.md` and `msg-delta-codex.md`.

Why off and not another round: the two-round limit on a topic is spent, each round found new routes by which a conversation's traces leave the conversation, and none of the remaining ones matter while no conversation exists.

## Open, in the order to fix

1. **Attachment text in the search-text store.** `social_ai_indexing` `FileTextStore` keeps extracted file text in `key_value`; the export's conversation filter does not cover it. A file once indexed and now used only in messages keeps its text in the copy. Fix: leave out that collection's entries for excluded file ids. Also ask whether a message attachment should ever be text-extracted.
2. **`secret://` attachments stay in the files archive.** `SiteExporter::packFiles()` builds exclusions for `public` and `private` only; Open Social's `secret://` files live under the private files directory. Fix: map `secret://` to the private archive's exclusions.
3. **Export from the command line has no write pause.** `SiteExportCommands` calls the exporter without the pause the web export takes, so a notice written between classification and dump can travel. Fix: the same pause, or one consistent snapshot. (Earlier todo: `2026-11-12-export-message-written-during-dump.md`.)
4. **A notice view with SQL rewriting off.** The views hook tags `activity` base tables only; a fields view on `message` or `message_field_data` can list conversation notices. Fix: the same unconditional restriction for those two base tables, with a test at both rewrite settings.
5. **Unrelated queued jobs dropped from the copy on an id match (MEDIUM, new in the last fix).** `ConversationRows.php:298` treats every untyped `entity_id` in any `activity*` queue as an activity id. Fix: read ids by each queue's payload shape.
6. **A file shared between a `secret://` and a `private://` record (MEDIUM, from the export read of `2be9819c..550dab7b`).** `SiteExporter.php:699` merges `secret://` targets into the private archive's exclusions, while `ConversationRows` decides "message-only" per file id. Two managed records can name the same physical file (`secret://messages/shared.txt` used only by a message, `private://messages/shared.txt` used by a node); the exclusion then removes bytes the node still needs. Fix: decide message-only use across every record that resolves to the same canonical path, and canonicalize targets (`./`, `../`) before excluding. Test with two aliased records. Moot while the export refuses with direct messages on (`SiteExporter::refusal()`); it matters again when that refusal is lifted.
7. Tests the read asked for: secret-scheme attachment, extracted-text store, a write during export, queue id collision, notice view with rewriting off, activity view at both rewrite settings.

## Already closed (keep)

Participant-only access to notices and activities (site manager, administrator and the first account refused), base-module notice fields, activity views at either rewrite setting, file usage rows, encoded-secret check on rewritten tables, messages not indexed for the assistant. The finding about existing sites was withdrawn under the fresh-install policy.

## Also before offering

The site-manager password-change door (role narrowing) must be closed on the same site, and the terms must say who can and cannot read a direct message, including the server operator and recovery copies.
