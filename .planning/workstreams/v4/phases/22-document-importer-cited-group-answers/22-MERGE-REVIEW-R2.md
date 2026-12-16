# Phase 22 Codex merge review, round 2 (orchestrator, codex exec read-only, 2026-11-07, hub 1644932)

DO NOT MERGE

Round-1 recheck at `1644932` follows. “Would fail old code” is based on comparing assertions with the old implementation; I did not execute tests.

| Round-1 finding | Status | Code verification and regression-test assessment |
|---|---|---|
| **1. Reports/status expose moved Topics** | **FIXED** | `RunReportController.php:368,418` checks view access and merges access/node cache metadata. `SearchStatus.php:243` requires a current group relationship and view access before counting/listing. `CurrentTopicAccessTest.php:110,150` would fail on the old title/link exposure and incorrect counts. |
| **2. Refresh bypasses update permission** | **PARTLY** | `RefreshAccessCheck.php:47` checks relationship, view and update access; routing requires it at `localnodes_import.routing.yml:86`. The service checks twice, but its second check reuses stale state—finding below. Tests at `CurrentTopicAccessTest.php:188,211` would fail old code, but exercise refusals **before fetching**, not revocation during fetching. |
| **3. Uncited sentences survive** | **PARTLY** | `CitationRewriter.php:94,122` now removes ordinary uncited sentences. Its heading/colon exceptions still admit substantive uncited claims. New cases at `CitationRewriterTest.php:191` and `SupportCheckOverviewTest.php:95` would fail old code, but miss these bypasses. |
| **4. Historical duplicates prevent re-import** | **FIXED** | Both duplicate paths now pass through `DuplicateFinder.php:145`, requiring a current relationship to the requested group. Tests at `CurrentTopicAccessTest.php:228,251` would fail old code: it returned “duplicate” instead of creating a replacement and retaining the upload. |
| **5. Browser interception misses server AI calls** | **FIXED, statically** | The test subscriber forces chat/embedding outputs at `localnodes_platform/tests/modules/localnodes_a11y_ai_guard/src/EventSubscriber/AiGuardSubscriber.php:66`, and stops unanswered calls at `:88`. Setup enables it before seeding. The final harness fails against the old tree because the module is absent; that alone is not behavioral proof of interception. Runtime provider-proxy behavior remains unverified here. |

Remaining findings, ordered by priority:

1. **blocker — The refresh recheck uses the pre-fetch Topic and stale authorization state.**  
   `html/modules/custom/localnodes_import/src/Service/RefreshFromSource.php:112,145`; `html/modules/custom/localnodes_import/src/Access/RefreshAccessCheck.php:59`

   `assertAllowed()` clears only the node access handler’s result cache. It does not reload `$topic`, the account, or other permission caches. Both checks inspect the same Topic object, and that object is subsequently saved.

   **Failure scenario:** while the source request is pending, a moderator changes ownership or another access-relevant Topic field so the requester can no longer edit it. The second check still sees the old fields. Saving that stale entity can also overwrite the moderator’s changes. The service additionally never rechecks the route’s import permission.

   **Suggested fix:** refresh the authorization context and reload the Topic before the final check; verify import permission as well. Detect concurrent revisions or apply the body change to the freshly loaded entity. Add a fetch-time mutation test asserting refusal and preservation of concurrent changes.

2. **blocker — Deduplication still reveals the existence of inaccessible Topics.**  
   `html/modules/custom/localnodes_import/src/Service/DuplicateFinder.php:145,171`; `html/modules/custom/localnodes_import/src/Service/TopicFactory.php:148,225`; `html/modules/custom/localnodes_import/src/Controller/RunReportController.php:438,467`

   Duplicate candidates require current group membership and existence, but **no view-access check**.

   **Failure scenario:** another organizer’s imported Topic remains in G but is unpublished and inaccessible to the requester. Submitting matching bytes or its public source URL returns “Already here” and “This page/file is already in the group.” The report hides its title, but the outcome confirms the hidden Topic exists. The file path also discards the requester’s temporary upload.

   **Suggested fix:** exclude inaccessible candidates from user-visible deduplication, preserving the upload and creating the requester’s permitted Topic. Add same-group, inaccessible-candidate tests for both lookup paths.

3. **should-fix — Formatting still bypasses the uncited-claim filter.**  
   `html/modules/custom/social_ai_indexing/src/Citation/CitationRewriter.php:125,151`

   Every Markdown heading line survives untouched, and any sentence ending in a colon qualifies as boilerplate.

   **Failure scenario:** after a supported sentence, either of these unsupported claims survives:

   ```text
   Supported fact [R1].
   ## The group was founded on the moon in 1850
   ```

   ```text
   Supported fact [R1].
   The group was founded on the moon in 1850:
   ```

   The support check judges only cited units, so neither claim needs supporting evidence.

   **Suggested fix:** restrict exceptions to fixed, non-substantive text, or validate heading/intro claims too. Add these cases through both answer paths.

4. **follow-up — The server-AI test erases earlier suite violations.**  
   `tests/a11y/server-ai.spec.ts:51`; `tests/a11y/global-teardown.ts:20`

   The individual spec deletes the same counters that teardown relies on for its whole-suite assertion.

   **Failure scenario:** an earlier request records a `reached` violation whose exception is swallowed by application code. This spec clears it, and teardown can subsequently pass. The current subscriber still stops that call; the defect weakens regression detection.

   **Suggested fix:** keep suite counters cumulative and compare snapshots for individual-test assertions.

Additional checks and limits:

- Both gate matrix entries are required by the image build (`.github/workflows/build-image.yml:25,71`); `CurrentTopicAccessTest` is included in gate-a.
- The AI guard lives under `tests/modules`, is hidden, and has no production install dependency. Discovery requires test scanning; the committed settings enable that only for DDEV.
- **Not every no-answer kind is identical:** ordinary no-answer reasons share scope-specific copy, while empty-output, provider and guard failures retain the distinct fallback (`CitationRewriteSubscriber.php:179`; `CitationGuardAgentRunner.php:84`).
- The importer’s new Composer dependencies have locked versions and source references. I found no new config update hook or entrypoint `drush config:set`.
- No tests, installs, network commands or file modifications were performed. Core/contrib/vendor are absent, so actual RQ-13 cache behavior, SSRF transport enforcement, provider interception, final DeepChat sanitization, fresh installation, vector preservation on provider failure and CI execution could not be verified. Other lanes’ changes were excluded.

Overall verdict: **DO NOT MERGE**.
hook: Stop
hook: Stop Completed
