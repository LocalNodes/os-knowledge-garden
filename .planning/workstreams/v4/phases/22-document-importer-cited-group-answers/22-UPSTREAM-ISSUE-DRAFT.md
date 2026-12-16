# Draft drupal.org issue: drupal/ai, a rate-limit error mid-batch deletes vectors and indexes nothing

**Status: draft, not posted.** It waits for Tom's word. Before posting, search the AI issue queue for an existing report ("indexItems 429", "rate limit indexing", "deleteIndexItems before embedding") and add to that one instead if it exists.

## Issue metadata

- **Title:** AI Search: a rate-limit error (429) partway through indexItems() deletes the batch's existing vectors and marks none of it indexed
- **Project:** AI (drupal/ai)
- **Version:** 1.3.x-dev (seen at commit 3178fbc9118d299d59134b03440398c0bcb4764b)
- **Component:** AI Search
- **Category:** Bug report
- **Priority:** Normal
- **Status:** Active

## Problem/Motivation

`AiVdbProviderClientBase::indexItems()` (src/Base/AiVdbProviderClientBase.php) does three things in this order for a batch of items:

1. Calls `deleteIndexItems()` for every item id in the batch.
2. Loops over the items and calls `$embedding_strategy->getEmbedding()` for each one, inserting its chunks into the collection as it goes.
3. Returns the ids that got through.

The loop only catches `AiUnsafePromptException`. Any other exception from the embeddings call ends the method. A provider's rate-limit or quota error is the common case. With the Gemini provider a 429 surfaces as `Gemini\Exceptions\ErrorException`; with others it may be `AiRateLimitException` or `AiQuotaException`. The exception isn't a `SearchApiException`, so `Index::indexItems()` and `PostRequestIndexing::destruct()` don't catch it either.

The result for that batch:

- Every item's old vectors are gone (step 1 already ran).
- Items embedded before the error have new vectors in the collection, but search_api never marks them indexed, so they're deleted and embedded again on the next pass.
- Items after the error have no vectors until a later pass succeeds.
- The rest of that cron pass stops, so other indexes queued after this one don't run.

On a new site this only delays indexing. On a site that already has vectors, a reindex during a rate-limit window removes content that search could find before, and keeps it out until the limit lifts. With a low per-minute limit and a large `cron_limit`, every cron pass hits the limit at about the same point, so the index never finishes and each pass spends quota for nothing.

### Steps to reproduce

1. Set up AI Search with a VDB provider (we used Qdrant) and an embeddings provider with a per-minute request limit (we used Gemini `gemini-embedding-001` on a free key: 100 embedding requests a minute).
2. Use an embedding strategy that sends several requests per item (for example contextual chunks, chunk size 384), and leave the index's `cron_limit` at 50.
3. Index enough content that one batch needs more than the per-minute limit (we had 28 pending items, about 130 requests).
4. Run `drush cron:run search_api_cron --force` (or `drush search-api:index`) a few times, a minute or more apart.
5. Optionally, index the content once with a small batch size, then trigger a reindex and repeat step 4.

### Actual result

- Every pass ends with the provider's 429 error. The tracker's indexed count never moves (ours stayed at 7 of 35 for 30 passes).
- After step 5, items that were searchable before the reindex return no vector results.
- Each pass uses up part of the provider's quota without saving anything.
- It isn't only 429s. Any error from the embeddings call has the same effect, because the old vectors are deleted before any embedding is made. In a second run (2026-11-06, batches of 2), the provider returned a 503 ("The service is currently unavailable") partway through a batch. The collection's point count fell from 106 to 48. The items' old vectors were gone, nothing was saved, and the count only recovered when a later pass indexed the same items again. A per-minute 429 later did the same (234 to 166).
- A batch-size limit can't keep a batch under a per-minute cap. One long document produced 68 chunks, so 68 embedding calls. Two such documents exceed a 100-a-minute limit even with a batch size of 2.

### Expected result

A rate-limit error should cost at most the items it actually stopped, never content that was already indexed. Either:

- the items embedded before the error are reported as indexed, and the rest stay pending with their old vectors intact; or
- the call is retried after the provider's suggested delay, and only gives up (leaving the old vectors in place) if the retries fail.

## Proposed resolution

Two changes, either useful alone:

1. **Embed before deleting.** Build each item's embeddings first. Only when an item's embeddings succeed, delete that item's old vectors and insert the new ones, then add its id to the returned list. Items that fail keep their old vectors and stay pending. The batch-level `deleteIndexItems()` call at the top goes away, or moves per item.
2. **Stop cleanly on provider errors.** Catch `AiRateLimitException` and `AiQuotaException` (and, where providers don't map their errors yet, the provider's 429 or 503) in the loop. Stop the loop there and return the ids that already succeeded, so search_api marks those indexed. Optionally retry once or twice with backoff first, honouring a Retry-After value when the provider gives one. If the loop has to give up, throw a `SearchApiException` so search_api logs it and moves on to the next index instead of ending the cron pass.

A related gap in the Gemini provider (separate issue, drupal/gemini_provider): `embeddings()` rethrows the client's exception unchanged (`@todo Handle the exception properly`), so callers can't tell a 429 from other errors. Mapping HTTP 429 to `AiRateLimitException` would let the fix above work without provider-specific code.

## Remaining tasks

- Agree on the approach (1, 2 or both).
- Patch and a Kernel test with a fake embeddings provider that throws a rate-limit exception on the Nth call: assert the earlier items are indexed, the old vectors of the rest are still there, and the method returns without a non-SearchApiException.

## User interface changes

None.

## API changes

`indexItems()` may return fewer ids than it was given without throwing; callers already handle that.

## Data model changes

None.

## Our local mitigation (not part of the issue text)

LocalNodes caps `cron_limit` at 8 on its AI-indexed indexes (22-26, commit d13a19e) so one batch stays under a free-tier key's per-minute limit. That doesn't stop a 429 from deleting vectors; it only makes one less likely. It also can't cover one long file: we've seen a single document need 68 embeddings.
