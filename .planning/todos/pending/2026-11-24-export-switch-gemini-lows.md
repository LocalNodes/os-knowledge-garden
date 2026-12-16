# Export switch: three LOW findings from the Gemini read, only partly recovered

The Gemini (Neon) read of `export-off` at `2dcb16e7` gave "Verdict: 0 HIGH, 1 MEDIUM, 3 LOW". Its file write was stopped by a prompt, so only part of the text was recovered: `~/Code/localnodes/lead-handoff/chief/reviews/export-off-2dcb16e7-antigravity-PARTIAL.txt`. The first LOW starts at `src/Export/ExportManager.php:101-103` (`download()`). The other two are not in the partial file.

- The MEDIUM (a request-time 404 before routing) is fixed in the fix round: `ExportRouteSubscriber::onRequest()`, with its test `ExportRouteSubscriberTest::testOffRefusesExportPagesBeforeRouting`.
- Below HIGH, so a todo (register H3). Next step: re-run the Gemini read so it writes its full list somewhere it may write, or ask the chief for the full text, then triage the three LOWs.
