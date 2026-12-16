# Phase 22 Codex merge review, round 3 (orchestrator, codex exec read-only, 2026-11-07, hub fc327bd)

DO NOT MERGE

Verified at `fc327bd`. Test assessments below compare assertions with the old implementation; I did **not** execute tests.

| Round-2 finding | Status | Verification and whether new tests fail on old code |
|---|---|---|
| Refresh uses stale Topic/authorization | **PARTLY** | `localnodes_import/src/Service/RefreshFromSource.php:140` reloads the Topic, checks revision/changed time, and saves the fresh entity. Import permission is now checked at `src/Access/RefreshAccessCheck.php:57`. However, permission-cache freshness remains incomplete—finding 1 below. `CurrentTopicAccessTest.php:282,296,316` and `RefreshFromSourceTest.php:367` would fail old code, but mutate entities/config **inside the refreshing process**, missing cross-process permission revocation. |
| Dedupe reveals inaccessible Topics | **FIXED** | `localnodes_import/src/Service/DuplicateFinder.php:180` requires view access for both lookup paths. `TopicFactory.php:151,228` supplies the importer. `CurrentTopicAccessTest.php:333,355` would fail old code: it returned duplicate instead of creating a separate Topic and retaining the file. |
| Heading/colon bypass | **FIXED** | `social_ai_indexing/src/Citation/CitationRewriter.php:130,159` restricts uncited headings and colon introductions to fixed text. `CitationRewriterTest.php:226,231`, `SupportCheckAssistantTest.php:96`, and `SupportCheckOverviewTest.php:153` would fail old code on the two reported examples. There is a new citation-bookkeeping regression—finding 2. |
| Suite counters erased | **FIXED** | `tests/a11y/server-ai.spec.ts:54` snapshots counters without clearing them; teardown checks the cumulative `reached` count at `global-teardown.ts:22`. The new monotonic assertion would fail the old reset **when an earlier `reached` violation exists**. That seeded setup is documented in `22-30-SERVER-AI-CUMULATIVE.txt`, but is not a permanent committed regression test. |

The fresh review of `1644932..fc327bd` found:

1. **blocker — Refresh still reuses cached Group permissions after concurrent revocation.**  
   `html/modules/custom/localnodes_import/src/Service/RefreshFromSource.php:184`  
   `html/modules/custom/localnodes_import/src/Access/RefreshAccessCheck.php:57`

   `assertAllowed()` resets the node access handler and user entity storage only. It leaves Group membership/calculated-permission memory, group-role storage/config, and global permission caches warm from the initial check.

   **Failure scenario:** an organizer begins refreshing a members-only Topic; while its source fetch waits, another request removes their membership or editing role. The Topic itself remains unchanged, so the revision check passes. The second authorization check can retain the earlier permission grant and save the replacement body after access was revoked.

   This is the same cross-process cache boundary explicitly handled by `RetrievalAccessCache::fresh()` and exercised by `RQ13StaleAccessTest.php:193,237`. The new refresh permission test instead calls `GroupRole::save()` in the same process (`CurrentTopicAccessTest.php:320`), allowing local invalidation to hide the gap.

   **Suggested fix:** establish the complete fresh authorization context before the final check, including membership, role/config and calculated-permission caches. Add a fetch-time test using the RQ-13 external-change simulation, asserting refusal and no new Topic revision. The missing resets are verified statically; runtime reproduction remains unperformed.

2. **should-fix — Removing a cited heading leaves orphan Sources entries and broken numbering.**  
   `html/modules/custom/social_ai_indexing/src/Citation/CitationRewriter.php:130`

   The new heading branch discards every non-allowlisted heading, including headings carrying valid citations. However, citation numbering and the `$citations` array were already built at lines 73–83.

   **Failure scenario**, with two valid retrieved sources:

   ```text
   ## Supported heading [R1].
   Another supported fact [R2].
   ```

   The heading disappears, leaving `Another supported fact [2].` and Sources entries `[1]` and `[2]`. Entry `[1]` is orphaned and the first visible citation is `[2]`. Both answer paths use this rewriter; production does not invoke `CitationInvariants::check()` afterward.

   **Suggested fix:** retain supported cited headings, or remove headings before collecting/numbering citations. Rebuild Sources from surviving markers and test this example through both answer paths.

One unchanged requirement gap remains:

3. **should-fix — No-answer replies are not identical across all kinds.**  
   `html/modules/custom/social_ai_indexing/src/EventSubscriber/CitationRewriteSubscriber.php:179`  
   `html/modules/custom/social_ai_indexing/src/Service/CitationGuardAgentRunner.php:84`

   Ordinary no-answer outcomes use `NO_ANSWER_GROUP`/`NO_ANSWER_SITE`, while empty output, rewrite failures and guard exits use the distinct `FALLBACK` text (`Citation/CitedAnswer.php:20,25,30`).

   **Failure scenario:** the same question receives observably different unsuccessful replies depending on how generation terminates.

   **Suggested fix:** use the same scope-specific reply for every unsuccessful answer and retain distinctions in internal reason codes. I did not establish a hidden-content oracle from this difference, so it is not a blocker.

The collapsed-panel CSS is scoped to `.chat-collapsed`; I found no additional security or data-loss regression there. Both gate matrix entries remain prerequisites of the image build (`.github/workflows/build-image.yml:25,71`), and the gate lists include the stale-access and support-check tests.

No files were modified and no network commands or tests were run. Core, contrib and vendor sources are absent, preventing runtime verification of Group cache behavior, SSRF transport enforcement, provider interception, final DeepChat sanitization, fresh installation, vector preservation on provider failure, or CI execution. Planning summaries and recorded test logs were treated as claims, not independent proof. Other lanes’ changes were excluded.

DO NOT MERGE
hook: Stop
hook: Stop Completed
