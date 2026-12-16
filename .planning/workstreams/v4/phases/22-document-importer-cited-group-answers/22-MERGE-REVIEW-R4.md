# Phase 22 Codex merge review, round 4 (orchestrator, codex exec read-only, 2026-11-07, hub 8637b5d)

MERGE WITH FOLLOW-UPS

Verified at `8637b5d`. Regression-test assessments below are by code inspection; I did not execute tests.

| Round-3 item | Status | Evidence and old-code test assessment |
|---|---|---|
| 1. Refresh keeps Group permission caches warm | **FIXED** | `localnodes_import/src/Service/RefreshFromSource.php:192` now calls `RetrievalAccessCache::fresh()` before authorization, including the post-fetch check. That helper resets membership/permission memory, config storage and access handlers. New tests at `CurrentTopicAccessTest.php:337,364` remove membership or the editing role through database changes while leaving process memory warm, and assert refusal with no new revision (`:498`). They target the old implementation’s missing resets and should fail there; runtime confirmation remains unperformed. |
| 2. Removed headings leave orphan Sources | **FIXED** | `social_ai_indexing/src/Citation/CitationRewriter.php:76` filters before numbering; `:152` retains cited headings. The exact reported example is covered at `CitationRewriterTest.php:226` and would fail old code. Both new Kernel heading tests also target the old orphan/numbering failure. The other two new unit cases (`:231,236`) already pass old code. |

The fresh review of the six-file scoped delta found one nonblocking correctness regression:

1. **should-fix — A cited heading preserves additional uncited sentences.**  
   `html/modules/custom/social_ai_indexing/src/Citation/CitationRewriter.php:152`

   The heading branch retains the entire line when **any** sentence contains a valid label, bypassing the sentence filtering below it. For example:

   ```text
   ## The group keeps fictional notes [R1]. The group was founded on the moon in 1850.
   ```

   With a valid R1, both sentences survive. The runtime support check does not close this gap: it judges only units containing labels (`Citation/SupportCheck.php:133`) and preserves uncited units when rebuilding (`:316,341`). Thus the fabricated second sentence reaches both answer paths even when the first sentence passes its support check.

   **Suggested fix:** apply sentence filtering inside headings, preserving the heading prefix and numbering only surviving citations. Add this mixed cited/uncited heading case to the unit and both answer-path tests. This is an answer-integrity issue; I found no associated hidden-content disclosure or data loss.

No new security or data-loss blocker was verified in this delta. Both gate matrix entries remain prerequisites of the image build (`.github/workflows/build-image.yml:25,71`), and the gate lists include the changed test classes (`scripts/ci/phase22-evals.sh:61,67`).

No network commands, tests, or file modifications were performed. I could not independently verify runtime Group-cache behavior, test failures against old code, fresh installation, transport-level SSRF enforcement, final browser sanitization, provider-failure vector preservation, or actual CI execution. Core/vendor dependencies are absent and contrib sources are partial. Planning summaries and recorded results were treated as claims; other lanes were excluded.
hook: Stop
hook: Stop Completed
