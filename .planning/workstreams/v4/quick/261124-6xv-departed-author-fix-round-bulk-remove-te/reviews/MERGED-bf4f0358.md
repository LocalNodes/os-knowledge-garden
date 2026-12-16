# Merged outside read of bf4f0358 (one fix round)

Codex (direct, read-only): `Verdict: 1 HIGH, 0 MEDIUM, 1 LOW`. Gemini Neon High (run by the chief through Orca after the direct call was denied): `Verdict: 0 HIGH, 1 MEDIUM, 1 LOW`.

| # | Sev | From | Finding | Outcome |
|---|---|---|---|---|
| 1 | HIGH | Codex 1 | An older private page (or post) handed to a former member after they left opened to them: the owner and created-before-departure checks both passed, in entity access and the listing exception. | Fixed: at departure the pages and posts they owned in that house are recorded; access and listings require the page to be on that list. Test `testOlderPageHandedOverAfterLeavingDoesNotOpen`: red on bf4f0358 by assertion, green after. |
| 2 | MEDIUM | Gemini 1 | Stale departures memo + a departure cleared elsewhere left an empty SQL condition group, so node queries for that person threw (fails closed). | Fixed in the same block (lead's choice: the HIGH fix rewrote it, and leaving a known crash there would be odd). Test `testADepartureClearedAfterTheListWasReadKeepsListingsWorking`: red on bf4f0358 with the predicted SQL syntax error, green after. |
| 3 | LOW | Codex 2 + Gemini 2 | Retained comment formatters add per-user cache metadata to public pages. | Todo `.planning/todos/pending/2026-11-24-retained-comment-formatters-public-cache.md`. |

Gemini's verification notes confirm the earlier MEDIUM (bulk remove), the three LOWs, this round's notice HIGH and the report-handler alerts as closed.

## Codex confirm read of 40100a71 (Codex only, Gemini out of quota)

`Verdict: 0 HIGH, 1 MEDIUM, 0 LOW`. It confirms the HIGH and Gemini's MEDIUM are closed on node, post, comment and listing paths, with no new hole (rejoin plus a second leave, a page moved in after leaving). The MEDIUM: departures recorded before this build have no owned-pages record, so they fail closed. Below HIGH, and moot before launch (no real site carries such departures; no `hook_update_N()` before launch): todo `.planning/todos/pending/2026-11-24-departed-author-snapshot-for-older-departures.md`. Also noted: the old-code red log for the handover test stops at the node assertion, so it does not show the post case red on its own.

## Lead's decision: main's unit test GroupNoticeCleanupTest::testNoActivityModuleDoesNotQueryAnyTables

The full unit run on 40100a71 failed this one test. Its matcher `hasDefinition()->with('activity')` rejects the new `hasDefinition('group_content')` question that the snapshot asks. The test's point (with nothing installed, remove() queries no tables) still holds, so the matcher now answers FALSE for every type. `schema()` must still never be called, and an empty owned record is asserted.
