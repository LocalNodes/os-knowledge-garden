# READY 1: comment on ai_search #3584070

- **Kind:** comment on an existing issue (no new issue, no merge request)
- **Where:** https://git.drupalcode.org/project/ai_search/-/work_items/3584070 ("Embedding provider failures are logged and dropped, so items are marked as indexed without vectors", opened 2026-11-09, no merge request yet)
- **Project / branch:** drupal/ai_search, issue targets 2.0.x; we run 1.3.0-alpha6
- **Replaces our draft:** `patches/issues/ai-search-rethrow-provider-limits.md`
- **Patch:** `patches/ai-search-rethrow-provider-limits.patch`. Do NOT attach. It applies to 1.3.x only (fails on 2.0.x, and on 2.0.x with MR !115). Offer it, share it only if asked.
- **What was tested, and where:** the failure was seen on our site (ai_search 1.3.0-alpha6, drupal/ai 1.5.2, Gemini embeddings, Qdrant). Our local patch runs on that site. Its Kernel test lives in our own module, not in the patch. The fallback named in point 1 was read in `EmbeddingBase::getRawEmbeddings()` on 2.0.x (lines 161 to 190) and 1.3.x on 2026-11-11.
- **Codex review (2026-11-11):** FIX; both blocking points are applied below. Round 2 on the edited text: POST.
- **Added after the reviews, not re-reviewed:** the sentence saying our Gemini provider is locally patched for batch embeddings. Stock gemini_provider has no batch support until #3589183 merges, so without that sentence point 1 would look like stock behaviour.
- **Before posting:** Tom reads it and puts it in his own words (drupal.org AI policy). Re-open the issue first: if a merge request has appeared, shorten to point 1 and an offer to test it.

## Text to post

I hit the same thing on 1.3.0-alpha6 (Gemini embeddings, Qdrant), through the rate-limit path. My Gemini provider carries a local batch-embeddings patch (the feature in gemini_provider #3589183), which is how my site reaches the batch path in point 1. Two things that may help with scope:

1. **The batch fallback makes a rate limit worse.** When `embeddingsCollection()` throws, `getRawEmbeddings()` falls back to one call per chunk for that batch. A 429 on one batch request turns into one more `embeddings()` call per chunk in that batch, against the limit the provider has just reported. Whatever is decided for a partial failure, it would help if `AiRateLimitException` and `AiQuotaException` skipped the single-chunk fallback.
2. **On "should a partial failure fail the whole item":** I run a narrower local change on 1.3.x. It rethrows only `AiRateLimitException`, `AiQuotaException` and an `AiRequestErrorException` with a 5xx code, and still logs and drops the chunk for every other exception, unsafe-prompt exceptions included, so it does not do the separate unsafe-prompt handling proposed here. That split has worked on my site. Letting embedding-provider failures propagate, as proposed here, would also cover my rate-limit case.

I can test a merge request against 1.3.x when there is one. My patch is for 1.3.x only and does not apply to 2.0.x; I can attach it if it is useful as a reference.

AI-Generated: Yes (an LLM helped trace the code and draft this comment; I reviewed and edited it).
