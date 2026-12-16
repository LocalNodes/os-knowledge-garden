# Phase 22 Codex merge review, round 1 (orchestrator, codex exec read-only, 2026-11-07, hub de7e4f6, scope a54207f^..de7e4f6 Phase 22 paths)

DO NOT MERGE

1. **blocker — Import reports and status expose Topics without checking current access.**  
   `html/modules/custom/localnodes_import/src/Controller/RunReportController.php:355`; `html/modules/custom/localnodes_import/src/Service/SearchStatus.php:230`  
   Import a Topic into G, move it to secret group H, then change its title. Another G organizer can still see its current title and URL through G’s historical report. Status lists likewise load referenced nodes without `access('view')`; their counts use the original import-group association.  
   **Fix:** check current entity access before exposing metadata, and restrict status queries to permitted Topics currently belonging to the group. Include access-result cache metadata.

2. **blocker — Refresh bypasses Topic update permission.**  
   `html/modules/custom/localnodes_import/localnodes_import.routing.yml:83`; `html/modules/custom/localnodes_import/src/Form/RefreshFromSourceConfirmForm.php:224`; `html/modules/custom/localnodes_import/src/Service/RefreshFromSource.php:129`  
   A user granted the documented bulk-create permission can refresh another person’s web Topic even when denied permission to update that Topic. The form checks its bundle, source field and group relationship; the service then saves it programmatically without an update-access check. This can overwrite local edits.  
   **Fix:** require Topic view/update access as well as import permission, and recheck authorization and group membership of the target before saving.

3. **should-fix — Uncited sentences bypass the support check.**  
   `html/modules/custom/social_ai_indexing/src/Citation/SupportCheck.php:317`; `html/modules/custom/social_ai_indexing/src/Citation/CitedAnswer.php:67`  
   For an answer such as “Supported fact [R1]. Fabricated fact.”, only the first sentence is judged. If it passes, the uncited second sentence survives unchanged. `CitedAnswer` accepts the answer because its citation array is nonempty. Both assistant and overview use this path.  
   **Fix:** reject or remove substantive sentences without valid source labels; explicitly allow any necessary boilerplate separately.

4. **should-fix — Historical duplicates prevent re-import after a Topic leaves the group.**  
   `html/modules/custom/localnodes_import/src/Service/DuplicateFinder.php:141`; `html/modules/custom/localnodes_import/src/Service/TopicFactory.php:148`  
   After a Topic moves from G to H, its import item still names G. Re-importing the same file into G finds that historical item, checks only that its node exists, deletes the new temporary upload and reports “Already here.” G receives no replacement Topic. The historical URL lookup has the same problem.  
   **Fix:** require a current relationship to the requested group for every duplicate candidate.

5. **should-fix — Browser-test AI interception does not prevent server-side AI calls.**  
   `tests/a11y/helpers/ai-guard.ts:44`; `tests/a11y/source-box.spec.ts:37`  
   The guard intercepts browser requests to two API paths. Visiting a Topic instead renders the installed Related Topics block, which calls `RelatedContentService::findRelated()` and executes the Gemini-backed search query. With a configured key and a cold embedding cache, that path can make a live call without appearing in the guard’s counters. Removing seed-time indexing does not cover page rendering.  
   **Fix:** mock or deny AI calls on the Drupal server throughout the browser suite, including rendering and background indexing.

Static checks confirm that the image build requires both Phase 22 gate matrix entries, and gate-b includes RQ-13. Ordinary no-answer paths share fixed copy within each scope; empty-output, provider and guard failures retain separate fallback responses.

I ran no tests, installs or network commands and modified no files. Core, contrib and vendor dependencies are absent here, so I could not verify actual RQ-13 cache behavior, SSRF transport enforcement, final DeepChat HTML sanitization, fresh-install execution, vector preservation on provider failure, or CI execution. Other lanes’ changes were excluded.
hook: Stop
hook: Stop Completed
